<div style="width:200px; float:left; background:#f2f2f2; min-height:400px; padding:10px;">
    <h3>Menu</h3>
    <ul>
        <?php $role = $this->session->userdata('role'); ?>

        <?php if ($role === 'admin'): ?>
            <li><a href="<?php echo site_url('admin_dashboard'); ?>">Admin Dashboard</a></li>
            <li><a href="<?php echo site_url('user'); ?>">User Management</a></li>
        <?php else: ?>
            <li><a href="<?php echo site_url('user_dashboard'); ?>">User Dashboard</a></li>
        <?php endif; ?>

        <li><a href="<?php echo site_url('auth/logout'); ?>">Logout</a></li>
    </ul>
</div>
