<!DOCTYPE html>
<html>
<head>
    <title>Users List</title>
</head>
<body>

<h1>All Users</h1>

<p>
    <a href="<?php echo site_url('user/create'); ?>">+ Create New User</a>
</p>

<?php if ($this->session->flashdata('success')): ?>
    <p style="color:green;"><?php echo $this->session->flashdata('success'); ?></p>
<?php endif; ?>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Member Since</th>
            <th>Profile</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($users)): ?>
            <?php foreach ($users as $index => $user): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><?php echo $user->fullName(); ?></td>
                    <td><?php echo $user->email(); ?></td>
                    <td><?php echo $user->memberSince(); ?></td>
                    <td>
                        <a href="<?php echo site_url('user/profile/' . $user->id()); ?>">
                            View Profile
                        </a>
                    </td>
                    <td>
                        <a href="<?php echo site_url('user/edit/' . $user->id()); ?>">Edit</a> |
                        <a href="<?php echo site_url('user/delete/' . $user->id()); ?>"
                           onclick="return confirm('Are you sure you want to delete this user?');">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">No users found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
