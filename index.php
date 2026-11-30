
<?php
$project_title = "Smart Inventory and Sales Management System";
$subtitle = "Manage Products, Sales and Inventory Smartly";

$modules = [
    "Product Management",
    "Category Management",
    "Supplier Management",
    "Customer Management",
    "Purchase Management",
    "Sales and Billing",
    "Stock Management",
    "Automated Stock Alerts",
    "Reports and Analytics"
];

$technologies = [
    "Core PHP",
    "MySQL",
    "HTML5",
    "CSS3",
    "JavaScript",
    "Bootstrap 5"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $project_title; ?></title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #263248;
            line-height: 1.6;
        }

        header {
            background: #172554;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            font-size: 22px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        .hero {
            background: #1e3a8a;
            color: white;
            text-align: center;
            padding: 65px 20px;
        }

        .hero h1 {
            font-size: 34px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 17px;
            color: #dbeafe;
        }

        .container {
            width: 85%;
            max-width: 1100px;
            margin: 35px auto;
        }

        .section {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        h2 {
            color: #1e3a8a;
            margin-bottom: 15px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .item {
            background: #eff6ff;
            padding: 15px;
            border-radius: 7px;
            text-align: center;
            font-weight: bold;
        }

        .tech {
            display: inline-block;
            background: #dbeafe;
            color: #1e3a8a;
            padding: 8px 15px;
            margin: 5px;
            border-radius: 20px;
        }

        footer {
            background: #172554;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }

        @media(max-width: 700px) {
            header {
                flex-direction: column;
                gap: 10px;
            }

            nav a {
                margin: 5px;
                font-size: 13px;
            }

            .hero h1 {
                font-size: 25px;
            }

            .grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .container {
                width: 92%;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>Smart Inventory</h2>

    <nav>
        <a href="#about">About</a>
        <a href="#objectives">Objectives</a>
        <a href="#modules">Modules</a>
        <a href="#technology">Technology</a>
    </nav>
</header>

<section class="hero">
    <h1><?php echo $project_title; ?></h1>
    <p><?php echo $subtitle; ?></p>
    <p>MCA Semester 2 Project</p>
</section>

<div class="container">

    <section class="section" id="about">
        <h2>1. Project Introduction</h2>

        <p>
            The Smart Inventory and Sales Management System
            is a web-based application developed to manage
            products, purchases, sales and inventory efficiently.
            It helps businesses maintain accurate stock records,
            monitor sales and identify products that need
            restocking.
        </p>
    </section>

    <section class="section" id="objectives">
        <h2>2. Project Objectives</h2>

        <ul>
            <li>Manage products and categories.</li>
            <li>Maintain supplier and customer information.</li>
            <li>Record purchases and sales transactions.</li>
            <li>Automatically update stock quantities.</li>
            <li>Generate low-stock alerts.</li>
            <li>Provide sales and inventory reports.</li>
        </ul>
    </section>

    <section class="section" id="modules">
        <h2>3. Project Modules</h2>

        <div class="grid">

            <?php foreach ($modules as $module) { ?>

                <div class="item">
                    <?php echo htmlspecialchars($module); ?>
                </div>

            <?php } ?>

        </div>
    </section>

    <section class="section" id="technology">
        <h2>4. Technologies Used</h2>

        <?php foreach ($technologies as $technology) { ?>

            <span class="tech">
                <?php echo htmlspecialchars($technology); ?>
            </span>

        <?php } ?>

    </section>

    <section class="section">
        <h2>5. Expected Outcome</h2>

        <p>
            The system will reduce manual work, improve stock
            accuracy, simplify sales tracking and help businesses
            manage their inventory more effectively.
        </p>
    </section>

</div>

<footer>
    <p>
        MCA Semester 2 |
        Smart Inventory and Sales Management System
    </p>
</footer>

</body>
</html>
