<?php

require 'includes/auth.php';

include 'includes/header.php';

include 'includes/sidebar.php';

?>

<div class="content">

<div class="topbar">

<h4>

Welcome,

<?php echo $_SESSION['user_name']; ?>

</h4>

</div>

<div class="container-fluid mt-4">

<div class="row">

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h5>Total Products</h5>

<h2>9</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h5>USD / INR</h5>

<h2>₹ 86.15</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h5>Today's Procurement</h5>

<h2>Live</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h5>Suggested CIF</h5>

<h2>Ready</h2>

</div>

</div>

</div>

</div>

<div class="row mt-4">

<div class="col-md-8">

<div class="card">

<div class="card-header">

Latest Market Overview

</div>

<div class="card-body">

<p>

Welcome to MESIGO Export Intelligence System.

</p>

<p>

Next Step:

Live Procurement API

</p>

<p>

Live CIF Engine

</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card">

<div class="card-header">

Quick Info

</div>

<div class="card-body">

User :

<?php echo $_SESSION['user_name']; ?>

<br><br>

Role :

<?php echo $_SESSION['role']; ?>

</div>

</div>

</div>

</div>

</div>

</div>

</body>

</html>