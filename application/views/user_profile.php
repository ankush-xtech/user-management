<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
</head>
<body>

<h1>User Profile</h1>

<h2><?php echo $user->fullName(); ?></h2>

<p><strong>Email:</strong> <?php echo $user->email(); ?></p>
<p><strong>Age:</strong> <?php echo $user->age(); ?> years</p>
<p><strong>Member Since:</strong> <?php echo $user->memberSince(); ?></p>

<p>
    <a href="<?php echo site_url('user'); ?>">← Back to Users List</a>
</p>

</body>
</html>
