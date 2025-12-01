<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
</head>

<body>

    <h1>Register Page </h1>

    <?php echo validation_errors(); ?>

    <?php echo form_open('auth/register'); ?>

    <p>
        <label>First Name:</label><br>
        <input type="text" name="first_name" value="<?php echo set_value('first_name'); ?>">
    </p>

    <p>
        <label>Last Name:</label><br>
        <input type="text" name="last_name" value="<?php echo set_value('last_name'); ?>">
    </p>

    <p>
        <label>Email:</label><br>
        <input type="text" name="email" value="<?php echo set_value('email'); ?>">
    </p>
    <p>
        <label>Date Of Birth</label><br>
        <input type="date" name="dob" value="<?php echo set_value('dob'); ?>">
    </p>
    <p>
        <label>Password:</label><br>
        <input type="password" name="password">
    </p>

    <p>
        <label>Confirm Password:</label><br>
        <input type="password" name="confirm_password">
    </p>

    <p>
        <button type="submit">Register</button>
    </p>

    <?php echo form_close(); ?>

    <p>
        Already have an account? <a href="<?php echo site_url('auth/login'); ?>">Login here</a>
    </p>

</body>

</html>