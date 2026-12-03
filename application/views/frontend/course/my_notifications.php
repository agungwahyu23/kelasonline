<main>
    <section class="slider-area slider-area2">
        <div class="single-slider slider-height2">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-11 col-md-12">
                        <div class="hero__caption hero__caption2">
                            <h1>Notifikasi</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="container" style="padding-top: 120px; padding-bottom: 60px;">
        <div class="card">
            <div class="card-body">
                <?php if (empty($notifications)): ?>
                    <p class="text-center text-muted">Belum ada notifikasi.</p>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($notifications as $n): ?>
                            <div class="list-group-item <?php echo $n->is_read ? '' : 'list-group-item-warning'; ?>">
                                <div class="d-flex w-100 justify-content-between">
                                    <h5 class="mb-1"><?php echo htmlspecialchars($n->title); ?></h5>
                                    <small><?php echo date('d-m-Y H:i', strtotime($n->created_at)); ?></small>
                                </div>
                                <p class="mb-1"><?php echo nl2br(htmlspecialchars($n->message)); ?></p>
                                <?php if (!empty($n->url)): ?>
                                    <a href="<?php echo $n->url; ?>" class="btn btn-sm btn-primary mt-2">Buka</a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>