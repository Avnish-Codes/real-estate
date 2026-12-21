<?php

require_once __DIR__ . '/includes/functions.php';

$slug = trim($_GET['slug'] ?? '');

if ($slug === '') {
    http_response_code(404);
    exit('Property not found');
}

/*
|--------------------------------------------------------------------------
| Get Property
|--------------------------------------------------------------------------
*/
$st = db()->prepare("
    SELECT 
        p.*,
        a.name AS agent_name,
        a.email AS agent_email,
        a.phone AS agent_phone,
        a.photo AS agent_photo
    FROM properties p
    LEFT JOIN agents a ON a.id = p.agent_id
    WHERE p.slug = ?
      AND p.status = 'active'
    LIMIT 1
");

$st->execute([$slug]);

$p = $st->fetch();

if (!$p) {
    http_response_code(404);
    exit('Property not found');
}

/*
|--------------------------------------------------------------------------
| Property Images
|--------------------------------------------------------------------------
*/
$imgs = db()->prepare("
    SELECT *
    FROM property_images
    WHERE property_id = ?
    ORDER BY is_primary DESC, id ASC
");

$imgs->execute([(int)$p['id']]);

$images = $imgs->fetchAll();

/*
|--------------------------------------------------------------------------
| Property Amenities
|--------------------------------------------------------------------------
*/
$am = db()->prepare("
    SELECT a.name
    FROM amenities a
    INNER JOIN property_amenities pa
        ON pa.amenity_id = a.id
    WHERE pa.property_id = ?
    ORDER BY a.name ASC
");

$am->execute([(int)$p['id']]);

$amenities = $am->fetchAll();

$title = $p['title'];

include __DIR__ . '/includes/header.php';

?>

<div class="container py-5">

    <!-- Property Header / Gallery -->
    <div class="row g-4">

        <div class="col-lg-7">

            <?php
            $main = $images[0]['image'] ?? null;
            ?>

            <img
                class="gallery-main"
                src="<?= e($main ? url('uploads/' . $main) : url('assets/images/hero.svg')) ?>"
                alt="<?= e($p['title']) ?>"
            >

            <?php if (!empty($images)): ?>

                <div class="d-flex gap-2 mt-3 flex-wrap">

                    <?php foreach ($images as $im): ?>

                        <img
                            class="thumb"
                            src="<?= e(url('uploads/' . $im['image'])) ?>"
                            alt="<?= e($p['title']) ?>"
                        >

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>


        <!-- Property Summary -->
        <div class="col-lg-5">

            <span class="badge badge-soft">
                <?= e(ucfirst($p['listing_type'])) ?>
            </span>

            <h1 class="fw-bold mt-2">
                <?= e($p['title']) ?>
            </h1>

            <p class="text-secondary">

                <i class="bi bi-geo-alt"></i>

                <?= e($p['address']) ?>,
                <?= e($p['city']) ?>

            </p>

            <h2 class="text-primary">
                <?= money($p['price']) ?>
            </h2>


            <!-- Property Stats -->
            <div class="row g-3 my-3">

                <?php

                $stats = [
                    ['🛏', 'Bedrooms', $p['bedrooms']],
                    ['🛁', 'Bathrooms', $p['bathrooms']],
                    ['📐', 'Area', $p['area'] . ' sqft'],
                    ['🏢', 'Floor', $p['floor'] . ' / ' . $p['total_floors']]
                ];

                ?>

                <?php foreach ($stats as $x): ?>

                    <div class="col-6">

                        <div class="p-3 bg-light rounded">

                            <small class="text-secondary">
                                <?= $x[0] ?>
                                <?= e($x[1]) ?>
                            </small>

                            <div class="fw-bold">
                                <?= e((string)$x[2]) ?>
                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>


            <a href="#inquiry" class="btn btn-primary btn-lg w-100">
                Contact agent
            </a>

        </div>

    </div>


    <!-- Property Description + Forms -->
    <div class="row g-5 mt-2">

        <!-- Left -->
        <div class="col-lg-8">

            <h3>
                About this property
            </h3>

            <p class="text-secondary lh-lg">
                <?= nl2br(e($p['description'])) ?>
            </p>


            <!-- Amenities -->
            <h4 class="mt-5">
                Amenities
            </h4>

            <div class="row g-2">

                <?php if (!empty($amenities)): ?>

                    <?php foreach ($amenities as $a): ?>

                        <div class="col-md-4">

                            <div class="p-2 border rounded">
                                ✓ <?= e($a['name']) ?>
                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="col-12">
                        <p class="text-secondary">
                            No amenities listed for this property.
                        </p>
                    </div>

                <?php endif; ?>

            </div>

        </div>


        <!-- Right -->
        <div class="col-lg-4" id="inquiry">

            <div class="card p-4 shadow-sm">

                <!-- Schedule Visit -->
                <h4>
                    Schedule a visit
                </h4>

                <form
                    method="post"
                    action="<?= url('visit.php') ?>"
                >

                    <input
                        type="hidden"
                        name="_csrf"
                        value="<?= csrf_token() ?>"
                    >

                    <input
                        type="hidden"
                        name="property_id"
                        value="<?= (int)$p['id'] ?>"
                    >

                    <input
                        class="form-control mb-2"
                        name="name"
                        placeholder="Name"
                        value="<?= e(user()['name'] ?? '') ?>"
                        required
                    >

                    <input
                        class="form-control mb-2"
                        type="email"
                        name="email"
                        placeholder="Email"
                        value="<?= e(user()['email'] ?? '') ?>"
                        required
                    >

                    <input
                        class="form-control mb-2"
                        name="phone"
                        placeholder="Phone"
                        required
                    >

                    <div class="row g-2">

                        <div class="col">

                            <input
                                class="form-control"
                                type="date"
                                name="visit_date"
                                min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                                required
                            >

                        </div>

                        <div class="col">

                            <input
                                class="form-control"
                                type="time"
                                name="visit_time"
                                required
                            >

                        </div>

                    </div>

                    <textarea
                        class="form-control my-2"
                        name="message"
                        rows="3"
                        placeholder="Message"
                    ></textarea>

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >
                        Request visit
                    </button>

                </form>


                <hr>


                <!-- Inquiry -->
                <h5>
                    Send an enquiry
                </h5>

                <form
                    method="post"
                    action="<?= url('inquiry.php') ?>"
                >

                    <input
                        type="hidden"
                        name="_csrf"
                        value="<?= csrf_token() ?>"
                    >

                    <input
                        type="hidden"
                        name="property_id"
                        value="<?= (int)$p['id'] ?>"
                    >

                    <input
                        class="form-control mb-2"
                        name="name"
                        placeholder="Name"
                        value="<?= e(user()['name'] ?? '') ?>"
                        required
                    >

                    <input
                        class="form-control mb-2"
                        type="email"
                        name="email"
                        placeholder="Email"
                        value="<?= e(user()['email'] ?? '') ?>"
                        required
                    >

                    <input
                        class="form-control mb-2"
                        name="phone"
                        placeholder="Phone"
                        required
                    >

                    <textarea
                        class="form-control mb-2"
                        name="message"
                        rows="4"
                        placeholder="Message"
                        required
                    ></textarea>

                    <button
                        type="submit"
                        class="btn btn-dark w-100"
                    >
                        Submit enquiry
                    </button>

                </form>


                <hr>


                <!-- Agent -->
                <h6>
                    Agent
                </h6>

                <p class="mb-1">
                    <?= e($p['agent_name'] ?? 'Our property team') ?>
                </p>

                <?php if (!empty($p['agent_phone'])): ?>

                    <small>
                        <?= e($p['agent_phone']) ?>
                    </small>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>