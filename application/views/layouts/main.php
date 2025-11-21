<?php $this->load->view('layouts/header',isset($headerData) ? $headerData : []); ?>

<?php $this->load->view('layouts/sidebar') ?>


<div style="margin-left:220px; padding:10px;">
    <?php
    // $view holds the content view name, e.g. 'dashboard/index'
    // $viewData holds data for that view
    if (isset($view)) {
        // print_r($view);
        $this->load->view($view, isset($viewData) ? $viewData : []);
    }
    ?>
</div>


<?php $this->load->view('layouts/footer'); ?>