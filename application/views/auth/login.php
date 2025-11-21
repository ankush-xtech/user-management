<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h1>Login</h1>

<?php if ($this->session->flashdata('success')): ?>
    <p style="color:green;"><?php echo $this->session->flashdata('success'); ?></p>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <p style="color:red;"><?php echo $this->session->flashdata('error'); ?></p>
<?php endif; ?>

<?php echo validation_errors(); ?>

<?php echo form_open('auth/login'); ?>

<p>
    <label>Email:</label><br>
    <input type="text" name="email" value="<?php echo set_value('email'); ?>">
</p>

<p>
    <label>Password:</label><br>
    <input type="password" name="password">
</p>

<p>
    <button type="submit">Login</button>
</p>

<?php echo form_close(); ?>

<p>
    Don't have an account? <a href="<?php echo site_url('auth/register'); ?>">Register here</a>
</p>

</body>
</html>
