<?php
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' https://fonts.googleapis.com; font-src 'self' data: https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; upgrade-insecure-requests;");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>VALUE STATION Admin | Hero Slides</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css" />
</head>
<body class="admin-body">
    <header class="admin-header">
        <div>
            <p class="admin-label">VALUE STATION</p>
            <h1>Hero Slides Admin</h1>
        </div>
        <a class="admin-link" href="../index.php" target="_blank" rel="noreferrer">Open storefront</a>
    </header>

    <main class="admin-main">
        <section class="admin-panel">
            <div class="admin-panel__header">
                <div>
                    <p class="admin-label">CRUD</p>
                    <h2>Create or update a slide</h2>
                </div>
                <button class="admin-button admin-button--ghost" type="button" data-form-reset>Reset form</button>
            </div>

            <div class="admin-banner" data-admin-banner hidden></div>

            <form class="admin-form" data-slide-form>
                <input type="hidden" name="slide_id" />

                <div class="admin-field">
                    <label for="slide-title">Title</label>
                    <input id="slide-title" name="title" type="text" placeholder="All Products" required />
                </div>

                <div class="admin-field">
                    <label for="slide-subtitle">Subtitle</label>
                    <textarea id="slide-subtitle" name="subtitle" rows="3" placeholder="Quiet luxury essentials engineered for daily rotation." required></textarea>
                </div>

                <div class="admin-field">
                    <label for="slide-image">Image URL</label>
                    <input id="slide-image" name="image_url" type="url" placeholder="Paste the live slide image URL" required />
                </div>

                <div class="admin-field admin-field--split">
                    <div>
                        <label for="slide-button">Button Text</label>
                        <input id="slide-button" name="button_text" type="text" placeholder="Shop Now" required />
                    </div>
                    <div>
                        <label for="slide-link">Redirect Link</label>
                        <input id="slide-link" name="redirect_link" type="text" placeholder="./index.php#shop" required />
                    </div>
                </div>

                <label class="admin-checkbox">
                    <input name="is_active" type="checkbox" checked />
                    <span>Slide is active</span>
                </label>

                <button class="admin-button" type="submit" data-form-submit>Save slide</button>
            </form>
        </section>

        <section class="admin-panel admin-panel--table">
            <div class="admin-panel__header">
                <div>
                    <p class="admin-label">Listing</p>
                    <h2>Existing slides</h2>
                </div>
            </div>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Button</th>
                            <th>Redirect</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody data-slides-table>
                        <tr>
                            <td colspan="6">Loading slides...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script type="module" src="../assets/js/admin.js"></script>
</body>
</html>
