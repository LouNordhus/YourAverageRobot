<?php snippet('header') ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    body { padding-top: 0; }
    main.full { padding: 0; }
    #map { height: 100vh; width: 100%; }

    /* ---- TEXT OVERLAY ---- */
    #overlay {
        position: fixed;
        inset: 0;                         /* cover the whole screen */
        display: flex;
        flex-direction: column;
        justify-content: center;          /* center up/down */
        align-items: center;              /* center left/right */
        background: rgba(255, 255, 255, 0.85);
        z-index: 2000;                    /* sit on top of the map */
        pointer-events: none;             /* clicks go through to the map */
        animation: overlayOut 1s ease 4s forwards;  /* fade out after 4 seconds */
    }

    #overlay h1 {
        font-size: 64px;
        margin: 0;
        opacity: 0;
        animation: textIn 1.5s ease 0.3s forwards;
    }

    #overlay p {
        font-size: 22px;
        opacity: 0;
        animation: textIn 1.5s ease 1s forwards;
    }

    /* text slides up and fades in */
    @keyframes textIn {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* whole overlay fades away */
    @keyframes overlayOut {
        to { opacity: 0; visibility: hidden; }
    }
</style>

<!-- the overlay text -->
<div id="overlay">
    <h1>Your Average Robot</h1>
    <p>click a pin to visit a memory</p>
</div>

<main class="full">
    <div id="map"></div>
</main>

<script>
    const map = L.map('map').setView([38.63, -90.35], 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    <?php foreach ($site->find('posts')->children()->listed() as $post): ?>
        <?php if ($post->latitude()->isNotEmpty() && $post->longitude()->isNotEmpty()): ?>
            L.marker([<?= $post->latitude() ?>, <?= $post->longitude() ?>])
                .addTo(map)
                .bindPopup('<a href="<?= $post->url() ?>"><?= $post->title()->esc('js') ?></a>')
                .on('click', function (e) {
                    map.flyTo(e.latlng, 13);
                });
        <?php endif ?>
    <?php endforeach ?>
</script>

<?php snippet('footer') ?>