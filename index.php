<?php
// ==========================
// DATABASE CONNECTION
// ==========================
$host = "localhost";
$user = "root";
$password = "";
$database = "manjomo_barbershop";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ==========================
// BOOKING SYSTEM
// ==========================
$message = "";

if(isset($_POST['book_now'])){

    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $phone = $_POST['phone'];
    $service = $_POST['service'];
    $barber = $_POST['barber'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $payment = $_POST['payment'];

    $sql = "INSERT INTO bookings(firstname, lastname, phone, service, barber, booking_date, booking_time, payment_method)
            VALUES('$firstname','$lastname','$phone','$service','$barber','$date','$time','$payment')";

    if($conn->query($sql)){
        $message = "Appointment booked successfully!";
    } else {
        $message = "Booking failed!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manjomo Barbershop</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'DM Sans',sans-serif;
    background:#111;
    color:white;
}

nav{
    background:#000;
    padding:20px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
}

nav h1{
    color:gold;
}

nav a{
    color:white;
    margin-left:20px;
    text-decoration:none;
}

.hero{
    height:90vh;
    background:url('https://images.unsplash.com/photo-1622287162716-f311baa1a2b8?q=80&w=1400') center/cover;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
}

.hero h2{
    font-size:60px;
    background:rgba(0,0,0,0.6);
    padding:20px;
}

section{
    padding:60px 8%;
}

.title{
    font-size:40px;
    margin-bottom:30px;
    color:gold;
}

.services{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.card{
    background:#1c1c1c;
    padding:25px;
    border-radius:10px;
}

.card h3{
    color:gold;
    margin-bottom:15px;
}

.team{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.barber{
    background:#1c1c1c;
    padding:20px;
    text-align:center;
    border-radius:10px;
}

.barber img{
    width:100%;
    height:300px;
    object-fit:cover;
    border-radius:10px;
}

.barber h3{
    margin-top:15px;
    color:gold;
}

.booking-form{
    background:#1c1c1c;
    padding:30px;
    border-radius:10px;
}

.booking-form input,
.booking-form select{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:none;
    border-radius:5px;
}

.booking-form button{
    width:100%;
    padding:15px;
    background:gold;
    border:none;
    font-weight:bold;
    cursor:pointer;
}

.whatsapp-btn{
    display:inline-block;
    margin-top:20px;
    background:#25D366;
    color:white;
    padding:15px 25px;
    text-decoration:none;
    border-radius:5px;
}

.map{
    width:100%;
    height:400px;
    border:none;
}

.admin-table{
    width:100%;
    border-collapse:collapse;
}

.admin-table th,
.admin-table td{
    border:1px solid #444;
    padding:12px;
}

footer{
    background:black;
    text-align:center;
    padding:30px;
    margin-top:50px;
}

.success{
    background:green;
    padding:15px;
    margin-bottom:20px;
}

</style>
</head>

<body>

<!-- NAVIGATION -->
<nav>
    <h1>Manjomo Barbershop</h1>

    <div>
        <a href="#services">Services</a>
        <a href="#team">Barbers</a>
        <a href="#booking">Booking</a>
        <a href="#location">Location</a>
        <a href="#admin">Admin</a>
    </div>
</nav>

<!-- HERO -->
<div class="hero">
    <h2>Sharp Cuts. Timeless Craft.</h2>
</div>

<!-- SERVICES -->
<section id="services">
    <h2 class="title">Our Services</h2>

    <div class="services">

        <div class="card">
            <h3>Classic Haircut</h3>
            <p>Professional fade and styling.</p>
            <h4>MK 3,500</h4>
        </div>

        <div class="card">
            <h3>Hot Towel Shave</h3>
            <p>Luxury shave experience.</p>
            <h4>MK 2,500</h4>
        </div>

        <div class="card">
            <h3>VIP Package</h3>
            <p>Haircut + beard + massage.</p>
            <h4>MK 8,000</h4>
        </div>

    </div>
</section>

<!-- BARBERS -->
<section id="team">

    <h2 class="title">Our Barbers</h2>

    <div class="team">

        <div class="barber">
            <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?q=80&w=1000" alt="">
            <h3>Chisomo Manjomo</h3>
            <p>Master Barber</p>
        </div>

        <div class="barber">
            <img src="https://images.unsplash.com/photo-1503951914875-452162b0f3f1?q=80&w=1000" alt="">
            <h3>Takondwa Nkosi</h3>
            <p>Senior Barber</p>
        </div>

        <div class="barber">
            <img src="https://images.unsplash.com/photo-1517832606299-7ae9b720a186?q=80&w=1000" alt="">
            <h3>Mphatso Banda</h3>
            <p>Hair Specialist</p>
        </div>

    </div>

</section>

<!-- BOOKING -->
<section id="booking">

    <h2 class="title">Book Appointment</h2>

    <div class="booking-form">

        <?php if($message != ""){ ?>
            <div class="success"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST">

            <input type="text" name="firstname" placeholder="First Name" required>

            <input type="text" name="lastname" placeholder="Last Name" required>

            <input type="text" name="phone" placeholder="+265999000000" required>

            <select name="service" required>
                <option value="">Select Service</option>
                <option>Classic Haircut</option>
                <option>Hot Towel Shave</option>
                <option>VIP Package</option>
            </select>

            <select name="barber" required>
                <option value="">Choose Barber</option>
                <option>Chisomo Manjomo</option>
                <option>Takondwa Nkosi</option>
                <option>Mphatso Banda</option>
            </select>

            <input type="date" name="date" required>

            <input type="time" name="time" required>

            <!-- MOBILE MONEY -->
            <select name="payment" required>
                <option value="">Payment Method</option>
                <option>Airtel Money</option>
                <option>TNM Mpamba</option>
            </select>

            <button type="submit" name="book_now">
                Book Appointment
            </button>

        </form>

        <!-- WHATSAPP BUTTON -->
        <a class="whatsapp-btn"
           href="https://wa.me/265999123456?text=Hello%20Manjomo%20Barbershop,%20I%20want%20to%20book%20an%20appointment"
           target="_blank">
           Book via WhatsApp
        </a>

    </div>

</section>

<!-- GOOGLE MAP -->
<section id="location">

    <h2 class="title">Our Location</h2>

    <iframe class="map"
        src="https://maps.google.com/maps?q=Blantyre%20Malawi&t=&z=13&ie=UTF8&iwloc=&output=embed">
    </iframe>

</section>

<!-- ADMIN DASHBOARD -->
<section id="admin">

    <h2 class="title">Admin Dashboard</h2>

    <table class="admin-table">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Service</th>
            <th>Barber</th>
            <th>Date</th>
            <th>Time</th>
            <th>Payment</th>
        </tr>

        <?php

        $result = $conn->query("SELECT * FROM bookings ORDER BY id DESC");

        while($row = $result->fetch_assoc()){

        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['firstname']." ".$row['lastname']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['service']; ?></td>
            <td><?php echo $row['barber']; ?></td>
            <td><?php echo $row['booking_date']; ?></td>
            <td><?php echo $row['booking_time']; ?></td>
            <td><?php echo $row['payment_method']; ?></td>
        </tr>

        <?php } ?>

    </table>

</section>

<!-- FOOTER -->
<footer>

    <h3>Manjomo Barbershop</h3>

    <p>Blantyre, Malawi</p>

    <p>Phone: +265 999 123 456</p>

    <p>Email: manjomobarbershop@gmail.com</p>

</footer>

</body>
</html>