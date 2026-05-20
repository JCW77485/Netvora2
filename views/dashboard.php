<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Social Analytics SaaS</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="dark-mode">
    <div class="app-container">
        <aside class="sidebar">
            <div class="logo">Netvora2</div>
            <nav>
                <ul>
                    <li class="active"><a href="/dashboard">Overview</a></li>
                    <li><a href="/dashboard">Targets</a></li>
                    <li><a href="/dashboard">Analytics</a></li>
                    <li><a href="/billing">Billing</a></li>
                    <li><a href="/logout">Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="content">
            <header>
                <h1>Dashboard Overview</h1>
                <div class="user-info">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></div>
            </header>

            <div class="widgets">
                <div class="widget">
                    <h3>Total Targets</h3>
                    <p id="stat-targets">-</p>
                </div>
                <div class="widget">
                    <h3>Total Engagement</h3>
                    <p id="stat-engagement">-</p>
                </div>
                <div class="widget">
                    <h3>Top Quality Score</h3>
                    <p id="stat-top-qs">-</p>
                </div>
                <div class="widget">
                    <h3>Monthly Revenue</h3>
                    <p id="stat-revenue">$0.00</p>
                </div>
            </div>

            <section class="data-table">
                <h2>Latest 20 Videos</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Platform</th>
                            <th>Target</th>
                            <th>Views</th>
                            <th>ER</th>
                            <th>Quality Score</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody id="video-table-body">
                        <!-- Loaded via JS -->
                    </tbody>
                </table>
            </section>
        </main>
    </div>

    <script src="/assets/js/main.js"></script>
</body>
</html>
