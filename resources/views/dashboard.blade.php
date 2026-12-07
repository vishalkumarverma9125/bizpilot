
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BizPilot | Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #1e293b;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            background: #172033;
            color: white;
            padding: 25px 18px;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .logo span {
            color: #38bdf8;
        }

        .menu a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 8px;
            border-radius: 8px;
        }

        .menu a:hover,
        .menu a.active {
            background: #263650;
            color: white;
        }

        .main {
            flex: 1;
            padding: 30px;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 27px;
        }

        .profile {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .card p {
            color: #64748b;
            margin-bottom: 15px;
        }

        .card h2 {
            font-size: 27px;
        }

        .positive {
            color: #16a34a;
            font-size: 13px;
            margin-top: 10px;
        }

        .content-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .content-box h3 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 15px 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            color: #64748b;
            font-size: 13px;
        }

        .status {
            color: #15803d;
            background: #dcfce7;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 75px;
                padding: 20px 8px;
            }

            .logo {
                font-size: 17px;
                text-align: center;
            }

            .menu a {
                font-size: 0;
                text-align: center;
            }

            .menu a::first-letter {
                font-size: 18px;
            }

            .main {
                padding: 15px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .content-box {
                overflow-x: auto;
            }

            table {
                min-width: 550px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="logo">Biz<span>Pilot</span></div>

        <nav class="menu">
            <a href="/dashboard" class="active">▦ Dashboard</a>
            <a href="#">▣ Products</a>
            <a href="#">♙ Customers</a>
            <a href="#">▤ Sales</a>
            <a href="#">▥ Inventory</a>
            <a href="#">▧ Reports</a>
            <a href="#">⚙ Settings</a>
        </nav>

    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome back! Here's your business overview.</p>
            </div>

            <div class="profile">
                Admin 👤
            </div>
        </header>

        <section class="cards">

            <div class="card">
                <p>Total Revenue</p>
                <h2>₹45,800</h2>
                <div class="positive">+12.5% this month</div>
            </div>

            <div class="card">
                <p>Total Orders</p>
                <h2>256</h2>
                <div class="positive">+8.2% this month</div>
            </div>

            <div class="card">
                <p>Total Products</p>
                <h2>120</h2>
                <div class="positive">Inventory overview</div>
            </div>

            <div class="card">
                <p>Total Customers</p>
                <h2>85</h2>
                <div class="positive">+5 new customers</div>
            </div>

        </section>

        <section class="content-box">
            <h3>Recent Transactions</h3>

            <table>
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Order ID</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Rahul Sharma</td>
                        <td>#BP001</td>
                        <td>₹1,500</td>
                        <td><span class="status">Completed</span></td>
                    </tr>

                    <tr>
                        <td>Amit Verma</td>
                        <td>#BP002</td>
                        <td>₹2,200</td>
                        <td><span class="status">Completed</span></td>
                    </tr>

                    <tr>
                        <td>Priya Singh</td>
                        <td>#BP003</td>
                        <td>₹850</td>
                        <td><span class="status">Completed</span></td>
                    </tr>
                </tbody>
            </table>
        </section>

    </main>

</div>

</body>
</html>
