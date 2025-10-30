<?php
session_start();
require 'config.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header('Location: admin_login.php');
    exit;
}

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// Ensure CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_token'];

// Fetch stories grouped by status
$fetch = function ($status) use ($pdo) {
    $stmt = $pdo->prepare("SELECT id, name, email, story, created_at FROM stories WHERE status = :status ORDER BY created_at DESC");
    $stmt->execute([':status' => $status]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
};

$pending = $fetch('pending');
$approved = $fetch('approved');
$rejected = $fetch('rejected');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Admin Dashboard — Stories</title>
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <style>
        body {
            font-family: 'Arial', sans-serif;
            padding: 20px;
            background: linear-gradient(135deg, #ffe6f2, #ffd1e8);
            min-height: 100vh;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h1 {
            color: #d63384;
            font-weight: bold;
            text-shadow: 0 2px 6px rgba(255, 0, 128, 0.2);
        }

        /* Glassmorphic Card Wrapper */
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(255, 105, 180, 0.25);
            border: 1px solid rgba(255, 182, 193, 0.4);
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid rgba(255, 182, 193, 0.3);
            text-align: left;
            vertical-align: top;
        }

        th {
            background: linear-gradient(135deg, #ff66b3, #ff99cc);
            color: #fff;
            font-weight: bold;
        }

        /* Email Pink */
        a {
            color: #d63384;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        .actions form {
            display: inline-block;
            margin-right: 6px;
        }

        .btn {
            padding: 8px 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s, border 0.3s;
            border: 2px solid transparent;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.2);
            border: 2px solid #ffb3d9;
            box-shadow: 0 0 12px #ff66b3;
        }

        .approve {
            background: linear-gradient(135deg, #ff4da6, #ff80bf);
            color: #fff;
        }

        .reject {
            background: linear-gradient(135deg, #ff6666, #ff9999);
            color: #fff;
        }

        .logout {
            background: linear-gradient(135deg, #6c757d, #868e96);
            color: #fff;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
            transition: 0.2s;
        }

        .logout:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.3);
            border: 2px solid #ffb3d9;
            box-shadow: 0 0 12px #ff66b3;
        }

        .flash {
            margin-bottom: 15px;
            padding: 14px;
            background: linear-gradient(135deg, #ffe6ff, #ffd1f0);
            border: 1px solid #ff99cc;
            color: #d63384;
            border-radius: 8px;
            font-weight: bold;
            box-shadow: 0 2px 8px rgba(255, 0, 128, 0.15);
            text-align: center;
        }

        .empty {
            padding: 20px;
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(12px);
            border-radius: 8px;
            text-align: center;
            color: #d63384;
            font-size: 18px;
            box-shadow: 0 2px 8px rgba(255, 0, 128, 0.15);
        }

        .tab-wrapper {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .tab-btn {
            padding: 10px 18px;
            border: none;
            font-weight: bold;
            border-radius: 25px;
            cursor: pointer;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(8px);
            border: 2px solid transparent;
            transition: 0.3s;
            box-shadow: 0 3px 8px rgba(255, 105, 180, 0.2);
            color: #d63384;
        }

        .tab-btn:hover {
            transform: translateY(-3px);
            border: 2px solid #ff99cc;
            box-shadow: 0 0 12px rgba(255, 105, 180, 0.6);
        }

        .tab-btn.active {
            background: linear-gradient(135deg, #ff66b3, #ff99cc);
            color: #fff;
            box-shadow: 0 4px 12px rgba(255, 105, 180, 0.5);
        }
    </style>


</head>

<body>
    <header>
        <div>
            <h1>Admin Dashboard</h1>
            <div class="small-note">Welcome to the admin dashboard</div>
        </div>
        <div>
            <a class="logout" href="admin_dashboard.php?action=logout">Logout</a>
        </div>
    </header>

    <?php if ($flash): ?>
        <div class="flash"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>




    <!-- PENDING -->
    <section id="pending" class="panel active" aria-labelledby="pending-tab">
        <?php if (empty($pending)): ?>
            <div style="padding:18px;background:#fff;border-radius:6px">No pending stories.</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>pending</th>
                        <th>Name / Email</th>
                        <th>Story</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pending as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['name'] ?: '—') ?></strong><br>
                                <a href="mailto:<?= htmlspecialchars($row['email']) ?>"><?= htmlspecialchars($row['email']) ?></a>
                            </td>
                            <td class="story-preview"><?= nl2br(htmlspecialchars(mb_strimwidth($row['story'], 0, 1000, '...'))) ?></td>
                            <td>
                                <form method="post" action="approve.php" style="display:inline-block;margin-right:6px">
                                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                                    <button type="submit" class="btn approve" onclick="return confirm('Approve this story?')">Approve</button>
                                </form>

                                <form method="post" action="reject.php" style="display:inline-block">
                                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="btn reject" onclick="return confirm('Reject this story?')">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <!-- APPROVED -->
    <section id="approved" class="panel" aria-labelledby="approved-tab">
        <?php if (empty($approved)): ?>
            <div style="padding:18px;background:#fff;border-radius:6px">No approved stories yet.</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>approved </th>
                        <th>Name / Email</th>
                        <th>Story</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($approved as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['name'] ?: '—') ?></strong><br>
                                <a href="mailto:<?= htmlspecialchars($row['email']) ?>"><?= htmlspecialchars($row['email']) ?></a>
                            </td>
                            <td class="story-preview"><?= nl2br(htmlspecialchars(mb_strimwidth($row['story'], 0, 1000, '...'))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <!-- REJECTED -->
    <section id="rejected" class="panel" aria-labelledby="rejected-tab">
        <?php if (empty($rejected)): ?>
            <div style="padding:18px;background:#fff;border-radius:6px">No rejected stories.</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>rejected </th>
                        <th>Name / Email</th>
                        <th>Story</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rejected as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['name'] ?: '—') ?></strong><br>
                                <a href="mailto:<?= htmlspecialchars($row['email']) ?>"><?= htmlspecialchars($row['email']) ?></a>
                            </td>
                            <td class="story-preview"><?= nl2br(htmlspecialchars(mb_strimwidth($row['story'], 0, 1000, '...'))) ?></td>
                            <td>
                                <form method="post" action="reject.php" style="display:inline-block">
                                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                                    <input type="hidden" name="action" value="restore">
                                    <button type="submit" class="btn restore" onclick="return confirm('Restore this story to pending?')">Restore</button>
                                </form>
                                <form method="post" action="reject.php" style="display:inline-block">
                                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="btn reject" onclick="return confirm('Permanently reject this story?')">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <script>
        // Tab behaviour
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const target = btn.getAttribute('data-target');
                document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
                document.getElementById(target).classList.add('active');
            });
        });
    </script>
</body>

</html>