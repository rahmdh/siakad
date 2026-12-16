<div class="page-header">
    <h4 class="page-title"><?= isset($subtitle) ? $subtitle : $title ?></h4>
    <ul class="breadcrumbs">
        <li class="nav-home">
            <a href="#">
                <i class="flaticon-home"></i>
            </a>
        </li>
        <li class="separator">
            <i class="flaticon-right-arrow"></i>
        </li>
        <li class="nav-item">
            <a href="#"><?= $title; ?></a>
        </li>
        <?php
        if (isset($subtitle)) : ?>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="#"><?= $subtitle; ?></a>
            </li>
        <?php
        endif; ?>
    </ul>
</div>