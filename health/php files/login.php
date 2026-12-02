<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctor Login</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI';
}

/* BODY LAYOUT */
body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: linear-gradient(120deg, #3a6ea5, #5fa8d3);
}

/* HEADER */
header {
    height: 60px;
    background: #2c5f8a;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 30px;
}

header h1 {
    font-size: 20px;
}

/*nav a {
    color: white;
    margin-left: 20px;
    text-decoration: none;
}

nav a:hover {
    text-decoration: underline;
}*/

/* CENTER AREA */
.main {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* LOGIN BOX */
.container {
    width: 850px;
    height: 450px;
    background: white;
    border-radius: 17px;
    display: flex;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* LEFT IMAGE */
.left {
    width: 50%;
    background: url("doc.jpg") no-repeat center;
    background-size: cover;
}

/* RIGHT SIDE */
.right {
    width: 50%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 40px;
}

h2 {
    margin-bottom: 20px;
    color: #2c5f8a;
    text-align: center;
}

/* INPUT */
input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
}

input:focus {
    border-color: #2c5f8a;
    outline: none;
}

/* BUTTON */
button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    background: #2c5f8a;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

button:hover {
    background: #1f4a6a;
}

/* LINKS 
.links {
    margin-top: 10px;
    display: flex;
    justify-content: center;
    font-size: 14px;
}

.links a {
    text-decoration: none;
    color: #2c5f8a;
}*/

/* FOOTER */
footer {
    height: 50px;
    background: #2c5f8a;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 14px;
}
nav{
    display:flex;
    gap:10px;
    align-items:center;
}

.logout-btn{
    width:auto;
    background:white;
    color:#2c5f8a;
    border:none;
    padding:8px 14px;
    border-radius:8px;
    font-size:14px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.logout-btn:hover{
    background:#dfefff;
    transform:scale(1.05);
}

</style>
</head>

<body>

<!-- HEADER -->
<header>
    <h1>HealthCare System</h1>
    <nav>
        <a href="homepage.html">
        <button class="logout-btn">Home</button>
        </a>
        <!--<a href="logout.php">
        <button class="logout-btn">Logout</button>
        </a>-->
    </nav>
</header>

<!-- MAIN CONTENT -->
<div class="main">
    <div class="container">

        <!-- LEFT IMAGE -->
        <div class="left"></div>

        <!-- RIGHT SIDE -->
        <div class="right">

            <h2>Doctor Login</h2>

            <form action="login_process.php" method="POST">

                <input type="text"
                name="doctor_id"
                placeholder="Enter Doctor ID"
                required>

                <input type="password"
                name="password"
                placeholder="Enter Password"
                required>

                <button type="submit">
                    Login
                </button>

            </form>

            <!--<div class="links">
                <a href="#">Forgot Password?</a>
            </div>-->

        </div>

    </div>
</div>

<!-- FOOTER -->
<footer>
    © 2026 HealthCare System | All Rights Reserved
</footer>

</body>
</html>