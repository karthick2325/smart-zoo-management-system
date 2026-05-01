<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Total Animals Dashboard</title>
<link rel="stylesheet" href="../css/animals-dashboard.css">
</head>
<body>

<!-- SCROLL ENABLE CONTAINER -->
<div class="dashboard scroll-page">

    <!-- HEADER -->
    <div class="header">
        <div class="user">
            <img src="../images/icons/admin.png">
            <div>
                <h3>Welcome, Sarah</h3>
                <span>ADMIN</span>
            </div>
        </div>
        <h2>TOTAL ANIMALS DASHBOARD</h2>
    </div>

    <!-- TOP STATUS -->
    <div class="top-boxes">
        <div class="top-card">
            <p>Total Animals</p>
            <h1>35</h1>
            <button class="view-btn">View Details</button>
        </div>
        <div class="top-card green">
            <p>Healthy Animals</p>
            <h1>26</h1>
            <button class="view-btn">View Details</button>
        </div>
        <div class="top-card yellow">
            <p>Animals Needing Attention</p>
            <h1>4</h1>
            <button class="view-btn">View Details</button>
        </div>
        <div class="top-card red">
            <p>Critical Cases</p>
            <h1>5</h1>
            <button class="view-btn">View Details</button>
        </div>
    </div>

    <!-- ANIMAL CARDS -->
    <div class="cards">

        <div class="card">
            <img src="../images/animals/lion.png" class="animal-img">
            <div class="card-content">
                <h4>Lions</h4>
                <h2>3</h2>
                <div class="bottom-info">
                    <span class="status green">HEALTHY</span>
                    <button class="view-btn">VIEW DETAILS</button>
                </div>
            </div>
        </div>

        <div class="card">
            <img src="../images/animals/zebra.png" class="animal-img">
            <div class="card-content">
                <h4>Zebras</h4>
                <h2>5</h2>
                <div class="bottom-info">
                    <span class="status green">HEALTHY</span>
                    <button class="view-btn">VIEW DETAILS</button>
                </div>
            </div>
        </div>

        <div class="card">
            <img src="../images/animals/elephant.png" class="animal-img">
            <div class="card-content">
                <h4>Elephants</h4>
                <h2>2 / 3</h2>
                <div class="bottom-info">
                    <span class="status yellow">ATTENTION</span>
                    <button class="view-btn">VIEW DETAILS</button>
                </div>
            </div>
        </div>

        <div class="card">
            <img src="../images/animals/giraffe.png" class="animal-img">
            <div class="card-content">
                <h4>Giraffes</h4>
                <h2>4 / 4</h2>
                <div class="bottom-info">
                    <span class="status green">HEALTHY</span>
                    <button class="view-btn">VIEW DETAILS</button>
                </div>
            </div>
        </div>

        <div class="card">
            <img src="../images/animals/rhino.png" class="animal-img">
            <div class="card-content">
                <h4>Rhinos</h4>
                <h2>1</h2>
                <div class="bottom-info">
                    <span class="status yellow">ATTENTION</span>
                    <button class="view-btn">VIEW DETAILS</button>
                </div>
            </div>
        </div>

        <div class="card">
            <img src="../images/animals/rhino.png" class="animal-img">
            <div class="card-content">
                <h4>Rhinos</h4>
                <h2>1 / 3</h2>
                <div class="bottom-info">
                    <span class="status red">CRITICAL</span>
                    <button class="view-btn">VIEW DETAILS</button>
                </div>
            </div>
        </div>

        <div class="card">
            <img src="../images/animals/turtle.png" class="animal-img">
            <div class="card-content">
                <h4>Turtles</h4>
                <h2>6 / 7</h2>
                <div class="bottom-info">
                    <span class="status green">HEALTHY</span>
                    <button class="view-btn">VIEW DETAILS</button>
                </div>
            </div>
        </div>

    </div>

    <!-- ANIMALS NEEDING ATTENTION (FIXED ROW & COLUMN) -->
    <div class="attention">
        <h3>ANIMALS NEEDING ATTENTION</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Animal</th>
                    <th>Enclosure</th>
                    <th>Health Issue</th>
                    <th>Assigned Vet</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Zebra</td>
                    <td>Zebra Enclosure</td>
                    <td>Injured Leg</td>
                    <td>Dr. Kumar</td>
                    <td><span class="status yellow">ATTENTION</span></td>
                    <td><button class="view-btn">REVIEW</button></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Elephant</td>
                    <td>Elephant Habitat</td>
                    <td>Wound</td>
                    <td>Dr. Meena</td>
                    <td><span class="status red">CRITICAL</span></td>
                    <td><button class="view-btn">REVIEW</button></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- BOTTOM ICON NAVIGATION (RESTORED) -->
    <div class="bottom-bar">
        <div>
            <img src="../images/icons/home.png">
            <p>HOME</p>
        </div>
        <div>
            <img src="../images/icons/paw.png">
            <p>ANIMALS</p>
        </div>
        <div>
            <img src="../images/icons/message.png">
            <p>MESSAGES</p>
        </div>
        <div>
            <img src="../images/icons/admin.png">
            <p>PROFILE</p>
        </div>
    </div>

</div>

</body>
</html>
