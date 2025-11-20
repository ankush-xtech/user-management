<!DOCTYPE html>
<html>
<head>
    <title><?php echo isset($user) ? 'Edit User' : 'Create User'; ?></title>
</head>
<body>

<h1><?php echo isset($user) ? 'Edit User' : 'Create User'; ?></h1>

<?php if ($this->session->flashdata('error')): ?>
    <p style="color:red;"><?php echo $this->session->flashdata('error'); ?></p>
<?php endif; ?>

<?php
// form action: either user/create or user/edit/{id}
$action = isset($user)
    ? site_url('user/edit/' . $user['id'])
    : site_url('user/create');
?>

<?php echo form_open($action); ?>

<p>
    <label>First Name:</label><br>
    <input type="text" name="first_name" value="<?php echo set_value('first_name', isset($user['first_name']) ? $user['first_name'] : ''); ?>">
    <?php echo form_error('first_name'); ?>
</p>

<p>
    <label>Last Name:</label><br>
    <input type="text" name="last_name" value="<?php echo set_value('last_name', isset($user['last_name']) ? $user['last_name'] : ''); ?>">
    <?php echo form_error('last_name'); ?>
</p>

<p>
    <label>Email:</label><br>
    <input type="text" name="email" value="<?php echo set_value('email', isset($user['email']) ? $user['email'] : ''); ?>">
    <?php echo form_error('email'); ?>
</p>

<p>
    <label>Date of Birth:</label><br>
    <input type="date" name="dob" value="<?php echo set_value('dob', isset($user['dob']) ? $user['dob'] : ''); ?>">
    <?php echo form_error('dob'); ?>
</p>

<p>
    <button type="submit">
        <?php echo isset($user) ? 'Update User' : 'Create User'; ?>
    </button>
</p>

<?php echo form_close(); ?>

<p>
    <a href="<?php echo site_url('user'); ?>">← Back to Users List</a>
</p>

</body>
</html>
