<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once "config.php";

$recipes = array(
    array(
        'id'          => 'thepla-roll-ups',
        'name'        => 'Thepla Kathi Roll-ups',
        'product'     => 'Thepla Premix',
        'category'    => 'breakfast',
        'time'        => '15 Mins',
        'serves'      => '2 Servings',
        'level'       => 'Easy',
        'level_color' => '#10B981',
        'calories'    => '~180 kcal',
        'emoji_icon'  => 'bread',
        'desc'        => 'Roll up spiced potato mash or paneer inside freshly rolled Theplas for a perfect kid-friendly lunchbox meal packed with nutrition.',
        'ingredients' => array('Qwiksy Thepla Premix', 'Water & 1 tsp oil', 'Paneer cubes', 'Chopped capsicum', 'Green chutney', 'Chat masala'),
        'steps'       => array(
            'Knead the Qwiksy Thepla Premix with water and 1 tsp oil into a soft, smooth dough.',
            'Roll out thin circular flatbreads and roast on a tawa with oil until golden-brown spots appear on both sides.',
            'Spread green chutney on the cooked Thepla, add paneer filling and capsicum.',
            'Sprinkle chat masala generously, roll tightly and serve hot or wrap in foil for the lunchbox.'
        ),
        'tip'         => 'Add shredded cabbage for extra crunch and fibre!'
    ),
    array(
        'id'          => 'khichu-butter-bowl',
        'name'        => 'Classic Khichu ',
        'product'     => 'Khichu Premix',
        'category'    => 'traditional',
        'time'        => '10 Mins',
        'serves'      => '2 Servings',
        'level'       => 'Very Easy',
        'level_color' => '#10B981',
        'calories'    => '~210 kcal',
        'emoji_icon'  => 'bowl',
        'desc'        => 'Comforting home-style steamed Khichu served with a generous drizzle of hot groundnut oil and pickle masala (Achar Masala).',
        'ingredients' => array('Qwiksy Khichu Premix', '2.5 cups water', 'Groundnut oil', 'Gujarati pickle masala (Achar Masala)'),
        'steps'       => array(
            'Boil 2.5 cups of water in a saucepan with a pinch of salt.',
            'Slowly whisk in the Qwiksy Khichu Premix continuously to avoid lumps.',
            'Cover and steam on low heat for 5–7 minutes, stirring occasionally.',
            'Scoop into a bowl, drizzle raw groundnut oil, sprinkle pickle masala and serve warm.'
        ),
        'tip'         => 'For extra silky texture, stir vigorously while adding the mix to boiling water.'
    ),
    array(
        'id'          => 'handvo-bake',
        'name'        => 'Crispy Baked Sesame Handvo',
        'product'     => 'Handvo Premix',
        'category'    => 'traditional',
        'time'        => '25 Mins',
        'serves'      => '4 Servings',
        'level'       => 'Medium',
        'level_color' => '#F59E0B',
        'calories'    => '~250 kcal',
        'emoji_icon'  => 'cake',
        'desc'        => 'Savoury, healthy lentil cake filled with grated bottle gourd (lauki) and tempered with mustard seeds and sesame.',
        'ingredients' => array('Qwiksy Handvo Premix', 'Sour curd + water', 'Grated bottle gourd (lauki)', 'Sesame seeds', 'Mustard seeds', 'Curry leaves', 'Oil'),
        'steps'       => array(
            'Mix Handvo Premix with sour curd and water to form a thick, smooth batter.',
            'Fold in grated bottle gourd or mixed vegetables. Rest for 5 minutes.',
            'Prepare tempering of mustard seeds, sesame seeds, and curry leaves in hot oil, then pour over the batter.',
            'Bake in an oven at 180°C for 25 minutes or cook in a heavy non-stick pan until crust is crispy and golden.'
        ),
        'tip'         => 'A cast-iron skillet gives the crispiest bottom crust. Cover with a lid for the first 15 minutes.'
    ),
    array(
        'id'          => 'dhokla-cheese-twist',
        'name'        => 'Fusion Cheese Steamed Dhokla',
        'product'     => 'Dhokla Premix',
        'category'    => 'steam',
        'time'        => '12 Mins',
        'serves'      => '3 Servings',
        'level'       => 'Easy',
        'level_color' => '#10B981',
        'calories'    => '~160 kcal',
        'emoji_icon'  => 'steam',
        'desc'        => 'Classic soft, spongy white Dhokla layered with grated cheddar cheese and green chillies for a delightful modern twist.',
        'ingredients' => array('Qwiksy Dhokla Premix', 'Water + oil', 'Grated cheddar cheese', 'Mustard seeds', 'Chopped green chillies'),
        'steps'       => array(
            'Mix Dhokla Premix with water and oil to form a smooth, lump-free batter.',
            'Pour half the batter into a greased steamer plate and steam for 3 minutes.',
            'Sprinkle a generous layer of grated cheese and green chillies, then pour the remaining batter on top.',
            'Steam for another 8–10 minutes. Temper with mustard seeds in oil and cut into squares.'
        ),
        'tip'         => 'Add a pinch of turmeric to the batter for a beautiful golden colour.'
    ),
    array(
        'id'          => 'khaman-chaat',
        'name'        => 'Tangy Khaman Dhokla Chaat',
        'product'     => 'Khaman Premix',
        'category'    => 'snacks',
        'time'        => '15 Mins',
        'serves'      => '2 Servings',
        'level'       => 'Easy',
        'level_color' => '#10B981',
        'calories'    => '~195 kcal',
        'emoji_icon'  => 'spice',
        'desc'        => 'Deconstruct sweet-tangy Khaman Dhokla, topping it with yoghurt, sweet tamarind chutney, spicy mint chutney, and nylon sev.',
        'ingredients' => array('Qwiksy Khaman Premix', 'Water', 'Curd (whisked)', 'Sweet tamarind chutney', 'Green mint chutney', 'Nylon sev', 'Fresh coriander'),
        'steps'       => array(
            'Prepare fluffy Khaman Dhokla using the Qwiksy Khaman Premix standard instructions.',
            'Crumble 2–3 pieces of Khaman into a serving plate or bowl.',
            'Drizzle whisked sweet yoghurt, tamarind chutney, and mint chutney over it generously.',
            'Top with plenty of crispy nylon sev, fresh coriander, and pomegranate seeds for garnish.'
        ),
        'tip'         => 'Serve immediately once assembled, otherwise the sev softens.'
    ),
    array(
        'id'          => 'gota-monsoon-platter',
        'name'        => 'Crispy Dakor Gota Platter',
        'product'     => 'Gota Premix',
        'category'    => 'snacks',
        'time'        => '12 Mins',
        'serves'      => '4 Servings',
        'level'       => 'Easy',
        'level_color' => '#10B981',
        'calories'    => '~220 kcal',
        'emoji_icon'  => 'fry',
        'desc'        => 'Golden-fried spiced fritters made from chickpea flour, whole coriander seeds, and black pepper. Perfect with hot ginger tea.',
        'ingredients' => array('Qwiksy Gota Premix', 'Water', 'Oil for deep frying', 'Fried green chillies'),
        'steps'       => array(
            'Mix Qwiksy Gota Premix with water to form a thick, dropping-consistency batter.',
            'Rest the batter for 5 minutes to allow the spices to bloom.',
            'Drop small round spoonfuls of batter into medium-hot oil using a wet spoon.',
            'Deep fry until golden brown and crispy. Serve with sweet-sour kadhi and fried chillies.'
        ),
        'tip'         => 'Medium heat is key — too hot will burn the outside while leaving the inside raw.'
    ),
    array(
        'id'          => 'kathiyawadi-vada-pav',
        'name'        => 'Kathiyawadi Vada Pav Twist',
        'product'     => 'Kathiyawadi Vada Premix',
        'category'    => 'snacks',
        'time'        => '15 Mins',
        'serves'      => '3 Servings',
        'level'       => 'Easy',
        'level_color' => '#10B981',
        'calories'    => '~280 kcal',
        'emoji_icon'  => 'fry',
        'desc'        => 'Spicy, crunchy Vadas stuffed between pav buns with garlic chutney, offering a delicious Gujarati-Maharashtrian fusion.',
        'ingredients' => array('Qwiksy Kathiyawadi Vada Premix', 'Water', 'Oil for frying', 'Pav buns', 'Red garlic chutney'),
        'steps'       => array(
            'Prepare a stiff batter using Kathiyawadi Vada Premix and water — it should hold its shape.',
            'Shape into flat rounds using wet hands and deep fry on medium heat until golden brown all over.',
            'Slice the pav buns, spread red garlic chutney generously on one side.',
            'Place the hot fried Vada inside and press lightly. Serve immediately with extra chutney.'
        ),
        'tip'         => 'Butter and toast the pav on the tawa for a restaurant-style crispy exterior!'
    ),
    array(
        'id'          => 'bhajiya-chai-platter',
        'name'        => 'Crispy Bhajiya Chai Platter',
        'product'     => 'Bhajiya Mix',
        'category'    => 'snacks',
        'time'        => '10 Mins',
        'serves'      => '3 Servings',
        'level'       => 'Very Easy',
        'level_color' => '#10B981',
        'calories'    => '~195 kcal',
        'emoji_icon'  => 'fry',
        'desc'        => 'Classic monsoon-special onion or potato bhajiyas made instantly with our flour blend. Best paired with hot ginger tea.',
        'ingredients' => array('Qwiksy Bhajiya Mix', 'Sliced onions or potatoes', 'Oil for deep frying', 'Green chutney for serving'),
        'steps'       => array(
            'Add sliced onions or thin potato discs directly to the Bhajiya Mix in a bowl.',
            'Sprinkle water lightly and mix — the batter should coat the vegetables evenly without being runny.',
            'Deep fry in hot oil until they turn light golden and perfectly crispy.',
            'Drain excess oil and serve hot with green chutney and ginger chai.'
        ),
        'tip'         => 'Do not over-water the batter — onion releases its own moisture!'
    )
);

// ── Map each recipe to its matching product image ──────────
$productImages = array();
$prodQ = mysqli_query($conn, "SELECT name, image FROM products");
if ($prodQ) {
    while ($pr = mysqli_fetch_assoc($prodQ)) {
        $img = '';
        if ($pr['image'] != '') {
            if (strpos($pr['image'], 'uploads/') === 0 && file_exists($pr['image'])) {
                $img = $pr['image'];
            } elseif (file_exists('uploads/' . $pr['image'])) {
                $img = 'uploads/' . $pr['image'];
            } elseif (file_exists($pr['image'])) {
                $img = $pr['image'];
            }
        }
        $productImages[$pr['name']] = $img;
    }
}

$pageTitle = 'Recipe Ideas';
include "header.php";
?>
<style>
/* Recipes Page */

/* ── Hero ── */
.recipes-hero {
    background: linear-gradient(135deg, #0D1117 0%, #122A4D 55%, #1E3D6B 100%);
    padding: 80px 24px 100px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.recipes-hero::before {
    content: '';
    position: absolute;
    width: 700px; height: 700px;
    background: radial-gradient(circle, rgba(245,130,31,0.1) 0%, transparent 65%);
    top: -200px; right: -150px;
    border-radius: 50%;
    pointer-events: none;
}
.recipes-hero::after {
    content: '';
    position: absolute;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(245,130,31,0.07) 0%, transparent 65%);
    bottom: -100px; left: -80px;
    border-radius: 50%;
    pointer-events: none;
}
.recipes-hero-inner { position: relative; z-index: 2; max-width: 700px; margin: 0 auto; }
.recipes-hero-eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(245,130,31,0.14); border: 1px solid rgba(245,130,31,0.3);
    color: #F5821F; font-size: 11px; font-weight: 800; letter-spacing: 1.6px;
    text-transform: uppercase; padding: 6px 18px; border-radius: 50px;
    margin-bottom: 24px;
}
.recipes-hero-eyebrow-dot {
    width: 6px; height: 6px; background: #F5821F; border-radius: 50%;
    animation: pulseDot 1.6s ease-in-out infinite;
}
.recipes-hero h1 {
    font-size: clamp(28px, 5vw, 56px);
    font-weight: 900; color: #fff;
    line-height: 1.15; margin-bottom: 18px;
}
.recipes-hero h1 span { color: #F5821F; }
.recipes-hero-p {
    font-size: 16px; color: rgba(255,255,255,0.72);
    line-height: 1.75; max-width: 520px; margin: 0 auto 32px;
}
.hero-search-bar {
    display: flex; align-items: center; gap: 0;
    background: rgba(255,255,255,0.08); border: 1.5px solid rgba(255,255,255,0.18);
    border-radius: 50px; overflow: hidden;
    max-width: 460px; margin: 0 auto;
    backdrop-filter: blur(8px);
}
.hero-search-bar input {
    flex: 1; background: transparent; border: none; outline: none;
    padding: 14px 20px; font-size: 14px; color: #fff;
    font-family: inherit;
}
.hero-search-bar input::placeholder { color: rgba(255,255,255,0.45); }
.hero-search-bar button {
    background: #F5821F; border: none; cursor: pointer;
    padding: 14px 24px; color: #fff; font-weight: 700; font-size: 13px;
    display: flex; align-items: center; gap: 6px; white-space: nowrap;
    transition: background 0.2s;
}
.hero-search-bar button:hover { background: #e07015; }

/* ── Stats Bar ── */
.recipes-stats {
    background: linear-gradient(135deg, #122A4D 0%, #1E3D6B 100%);
    padding: 0;
    border-bottom: 1px solid rgba(255,255,255,0.08);
}
.recipes-stats-inner {
    max-width: 1100px; margin: 0 auto;
    display: grid; grid-template-columns: repeat(4, 1fr);
    padding: 0 24px;
}
.r-stat {
    padding: 28px 20px; text-align: center;
    border-right: 1px solid rgba(255,255,255,0.1);
}
.r-stat:last-child { border-right: none; }
.r-stat-num { font-size: 30px; font-weight: 900; color: #F5821F; line-height: 1; }
.r-stat-label { font-size: 12px; color: #FFFFFF !important; margin-top: 4px; font-weight: 600; letter-spacing: 0.5px; opacity: 0.9; }

/* ── Filter Tabs ── */
.recipes-filter-section { padding: 48px 24px 24px; max-width: 1100px; margin: 0 auto; }
.filter-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
.filter-title { font-size: 22px; font-weight: 800; color: var(--navy); }
[data-theme="dark"] .filter-title { color: #F1F5F9; }
.filter-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
.ftab {
    padding: 8px 20px; border-radius: 50px;
    background: var(--card); border: 1.5px solid var(--border);
    color: var(--text-soft); font-size: 13px; font-weight: 600;
    cursor: pointer; transition: all 0.2s; white-space: nowrap;
    user-select: none;
}
.ftab:hover { border-color: #F5821F; color: #F5821F; }
.ftab.active { background: #F5821F; border-color: #F5821F; color: #fff; }
.results-count { font-size: 13px; color: var(--text-soft); }
.results-count span { font-weight: 700; color: var(--orange); }

/* ── Recipe Grid ── */
.recipes-wrap { max-width: 1100px; margin: 0 auto; padding: 0 24px 64px; }
.recipe-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 28px;
}

/* ── Recipe Card ── */
.rcard {
    background: var(--card);
    border: 1.5px solid var(--border);
    border-radius: 20px;
    overflow: hidden;
    transition: transform 0.3s cubic-bezier(0.165,0.84,0.44,1),
                box-shadow 0.3s cubic-bezier(0.165,0.84,0.44,1),
                border-color 0.3s;
    cursor: pointer;
    display: flex; flex-direction: column;
}
.rcard:hover {
    transform: translateY(-8px);
    box-shadow: 0 24px 48px rgba(0,0,0,0.18);
    border-color: rgba(245,130,31,0.4);
}
.rcard.hidden { display: none; }

/* Card image zone */
.rcard-img {
    position: relative; height: 180px; overflow: hidden;
    background: linear-gradient(135deg, #122A4D, #1E3D6B);
    flex-shrink: 0;
}
.rcard-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
.rcard:hover .rcard-img img { transform: scale(1.06); }
.rcard-img-placeholder {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    flex-direction: column; gap: 10px;
}
.rcard-img-icon { /* CSS food icons */ }
.rcard-cat-chip {
    position: absolute; top: 12px; left: 12px;
    background: rgba(13,17,23,0.75); color: #F5821F;
    font-size: 10px; font-weight: 800; letter-spacing: 0.6px;
    text-transform: uppercase; padding: 4px 12px; border-radius: 50px;
    backdrop-filter: blur(6px); border: 1px solid rgba(245,130,31,0.3);
}
.rcard-time-chip {
    position: absolute; bottom: 12px; right: 12px;
    background: rgba(13,17,23,0.82); color: #fff;
    font-size: 11px; font-weight: 700;
    padding: 4px 12px; border-radius: 50px;
    display: flex; align-items: center; gap: 5px;
    backdrop-filter: blur(6px);
}
.rcard-time-chip svg { color: #F5821F; }

/* Card body */
.rcard-body { padding: 20px; flex: 1; display: flex; flex-direction: column; }
.rcard-badges { display: flex; gap: 6px; margin-bottom: 12px; flex-wrap: wrap; }
.rbadge {
    font-size: 10.5px; font-weight: 700; padding: 3px 10px; border-radius: 50px;
}
.rbadge-green { background: rgba(16,185,129,0.12); color: #10B981; border: 1px solid rgba(16,185,129,0.25); }
.rbadge-amber { background: rgba(245,158,11,0.12); color: #D97706; border: 1px solid rgba(245,158,11,0.25); }
.rbadge-blue { background: rgba(59,130,246,0.12); color: #3B82F6; border: 1px solid rgba(59,130,246,0.25); }
.rcard-name { font-size: 16px; font-weight: 800; color: #122A4D; margin-bottom: 8px; line-height: 1.35; }
[data-theme="dark"] .rcard-name { color: #F1F5F9 !important; }
.rcard-desc { font-size: 13px; color: #4B5563; line-height: 1.65; margin-bottom: 16px; flex: 1; }
[data-theme="dark"] .rcard-desc { color: #94A3B8; }
.rcard-footer {
    display: flex; align-items: center; justify-content: space-between;
    padding-top: 14px; border-top: 1px dashed var(--border);
}
.rcard-calories { font-size: 12px; color: var(--text-soft); display: flex; align-items: center; gap: 5px; }
.rcard-cta {
    display: inline-flex; align-items: center; gap: 6px;
    color: #F5821F; font-size: 12px; font-weight: 800;
    transition: gap 0.2s ease;
}
.rcard:hover .rcard-cta { gap: 10px; }
.rcard-cta-arrow {
    width: 22px; height: 22px; background: rgba(245,130,31,0.15);
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-size: 10px; transition: background 0.2s;
}
.rcard:hover .rcard-cta-arrow { background: rgba(245,130,31,0.3); }

/* ── Recipe Modal (Lightbox) ── */
.recipe-modal-overlay {
    display: none; position: fixed; inset: 0; z-index: 9990;
    background: rgba(7,11,18,0.88);
    backdrop-filter: blur(6px);
    align-items: flex-start; justify-content: center;
    padding: 24px 16px;
    overflow-y: auto;
}
.recipe-modal-overlay.open { display: flex; }
.recipe-modal {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 24px; width: 100%; max-width: 680px;
    margin: auto;
    overflow: hidden;
    position: relative;
    animation: modalSlideIn 0.3s cubic-bezier(0.165,0.84,0.44,1) forwards;
    box-shadow: 0 32px 80px rgba(0,0,0,0.45);
}
[data-theme="dark"] .recipe-modal {
    background: #1A2332;
    border-color: rgba(255,255,255,0.1);
}
@keyframes modalSlideIn {
    from { opacity: 0; transform: translateY(24px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
.modal-close {
    position: absolute; top: 16px; right: 16px; z-index: 20;
    width: 36px; height: 36px; border-radius: 50%;
    background: rgba(0,0,0,0.5); border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 20px; line-height: 1;
    backdrop-filter: blur(4px);
    transition: background 0.2s, transform 0.2s;
}
.modal-close:hover { background: #F5821F; transform: rotate(90deg); }

/* ── Modal image: full-width, not cropped ── */
.modal-img-wrap {
    width: 100%;
    height: 240px;
    overflow: hidden;
    flex-shrink: 0;
    background: linear-gradient(135deg, #122A4D, #1E3D6B);
    display: flex; align-items: center; justify-content: center;
}
.modal-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center center;
    display: block;
    background: #fff;
}
[data-theme="dark"] .modal-img-wrap img { background: #0D1117; }
.modal-hero-placeholder {
    width: 100%; height: 240px;
    background: linear-gradient(135deg, #122A4D, #1E3D6B);
    display: flex; align-items: center; justify-content: center;
}

/* ── Modal body text — always visible ── */
.modal-body { padding: 28px; }
.modal-product-tag {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(245,130,31,0.12); color: #F5821F;
    font-size: 11px; font-weight: 800; letter-spacing: 0.8px;
    text-transform: uppercase; padding: 4px 14px; border-radius: 50px;
    border: 1px solid rgba(245,130,31,0.3); margin-bottom: 14px;
}
.modal-title {
    font-size: 24px; font-weight: 900;
    color: #0D1117;
    line-height: 1.25; margin-bottom: 8px;
}
[data-theme="dark"] .modal-title { color: #F1F5F9; }
.modal-desc {
    font-size: 14px;
    color: #4B5563;
    line-height: 1.7; margin-bottom: 22px;
}
[data-theme="dark"] .modal-desc { color: #94A3B8; }
.modal-meta-row { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 24px; }
.modal-meta-chip {
    display: flex; align-items: center; gap: 6px;
    background: #F8FAFC; border: 1px solid #E2E8F0;
    padding: 6px 14px; border-radius: 50px; font-size: 12px;
    color: #374151; font-weight: 600;
}
[data-theme="dark"] .modal-meta-chip { background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.1); color: #CBD5E1; }
.modal-meta-chip svg { color: #F5821F; flex-shrink: 0; }
.modal-section-title {
    font-size: 11px; font-weight: 800; text-transform: uppercase;
    letter-spacing: 1.2px; color: #6B7280; margin-bottom: 12px;
}
[data-theme="dark"] .modal-section-title { color: #94A3B8; }
.modal-ingredients { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 24px; }
.ing-chip {
    background: #F8FAFC; border: 1px solid #E2E8F0;
    border-radius: 50px; padding: 6px 14px;
    font-size: 12.5px; color: #1F2937; font-weight: 500;
    display: flex; align-items: center; gap: 6px;
}
[data-theme="dark"] .ing-chip { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: #E2E8F0; }
.ing-chip::before { content: ''; width: 6px; height: 6px; background: #F5821F; border-radius: 50%; flex-shrink: 0; }
.modal-steps { list-style: none; margin-bottom: 24px; display: flex; flex-direction: column; gap: 14px; }
.modal-step { display: flex; gap: 14px; align-items: flex-start; }
.modal-step-num {
    width: 28px; height: 28px; border-radius: 50%;
    background: linear-gradient(135deg, #F5821F, #e07015);
    color: #fff; font-weight: 900; font-size: 12px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; margin-top: 2px;
    box-shadow: 0 4px 10px rgba(245,130,31,0.35);
}
.modal-step-text {
    font-size: 14px;
    color: #1F2937;
    line-height: 1.7; padding-top: 4px;
}
[data-theme="dark"] .modal-step-text { color: #E2E8F0; }
.modal-tip {
    background: rgba(245,130,31,0.07); border: 1px solid rgba(245,130,31,0.2);
    border-left: 4px solid #F5821F; border-radius: 0 12px 12px 0;
    padding: 14px 18px; margin-bottom: 24px;
    display: flex; gap: 10px; align-items: flex-start;
}
.modal-tip-icon { flex-shrink: 0; margin-top: 2px; }
.modal-tip-text { font-size: 13px; color: #374151; line-height: 1.65; }
[data-theme="dark"] .modal-tip-text { color: #CBD5E1; }
.modal-tip-text strong { color: #F5821F; }
.modal-actions { display: flex; gap: 10px; flex-wrap: wrap; }
.modal-btn-primary {
    display: inline-flex; align-items: center; gap: 8px;
    background: linear-gradient(135deg, #F5821F, #e07015);
    color: #fff; padding: 12px 24px; border-radius: 50px;
    font-weight: 700; font-size: 14px; text-decoration: none;
    border: none; cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
}
.modal-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(245,130,31,0.45); }
.modal-btn-secondary {
    display: inline-flex; align-items: center; gap: 8px;
    background: transparent; color: #F5821F;
    padding: 12px 24px; border-radius: 50px;
    font-weight: 700; font-size: 14px; text-decoration: none;
    border: 1.5px solid rgba(245,130,31,0.4); cursor: pointer;
    transition: all 0.2s;
}
.modal-btn-secondary:hover { background: rgba(245,130,31,0.1); border-color: #F5821F; }

/* ── No results ── */
.no-results {
    text-align: center; padding: 80px 20px;
    grid-column: 1 / -1; display: none;
}
.no-results-icon {
    width: 80px; height: 80px; border-radius: 50%;
    background: rgba(245,130,31,0.1); margin: 0 auto 20px;
    display: flex; align-items: center; justify-content: center;
}
.no-results h3 { font-size: 20px; font-weight: 800; color: var(--navy); margin-bottom: 8px; }
[data-theme="dark"] .no-results h3 { color: #F1F5F9; }
.no-results p { color: var(--text-soft); font-size: 14px; }

/* ── CTA Section ── */
.recipes-cta {
    background: linear-gradient(135deg, #122A4D, #1E3D6B);
    padding: 72px 24px;
    text-align: center;
    position: relative; overflow: hidden;
}
.recipes-cta::before {
    content: '';
    position: absolute;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(245,130,31,0.12) 0%, transparent 65%);
    top: -150px; right: -100px; border-radius: 50%; pointer-events: none;
}
.recipes-cta-inner { position: relative; z-index: 2; max-width: 560px; margin: 0 auto; }
.recipes-cta h2 { font-size: 32px; font-weight: 900; color: #fff; margin-bottom: 14px; }
.recipes-cta h2 span { color: #F5821F; }
.recipes-cta p { font-size: 15px; color: rgba(255,255,255,0.7); margin-bottom: 28px; line-height: 1.7; }

/* Placeholder SVG icons */
.icon-bowl { color: #F5821F; }

/* Responsive */
@media (max-width: 880px) {
    .recipes-stats-inner { grid-template-columns: repeat(2, 1fr); }
    .r-stat:nth-child(2) { border-right: none; }
}
@media (max-width: 600px) {
    .recipes-hero { padding: 56px 16px 72px; }
    .recipe-grid { grid-template-columns: 1fr; }
    .filter-header { flex-direction: column; align-items: flex-start; }
    .modal-body { padding: 20px; }
    .modal-title { font-size: 20px; }
    .recipes-stats-inner { grid-template-columns: repeat(2, 1fr); }
    .modal-actions { flex-direction: column; }
    .modal-btn-primary, .modal-btn-secondary { justify-content: center; }
}
</style>

<!-- Hero -->
<section class="recipes-hero">
    <div class="recipes-hero-inner">
        <div class="recipes-hero-eyebrow">
            <span class="recipes-hero-eyebrow-dot"></span>
            Kitchen Ideas
        </div>
        <h1>Explore <span>Qwiksy</span><br>Recipe Twists</h1>
        <p class="recipes-hero-p">Turn every Qwiksy premix packet into something extraordinary. From 10-minute monsoon snacks to festive platter ideas — all in your kitchen.</p>
        <div class="hero-search-bar">
            <input type="text" id="heroSearchInput" placeholder="Search recipes, e.g. Dhokla..." autocomplete="off">
            <button onclick="applyHeroSearch()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                Search
            </button>
        </div>
    </div>
</section>

<!-- Stats Bar -->
<div class="recipes-stats">
    <div class="recipes-stats-inner">
        <div class="r-stat">
            <div class="r-stat-num">8+</div>
            <div class="r-stat-label">Creative Recipes</div>
        </div>
        <div class="r-stat">
            <div class="r-stat-num">10</div>
            <div class="r-stat-label">Min Avg Prep Time</div>
        </div>
        <div class="r-stat">
            <div class="r-stat-num">100%</div>
            <div class="r-stat-label">Vegetarian</div>
        </div>
        <div class="r-stat">
            <div class="r-stat-num">0</div>
            <div class="r-stat-label">Preservatives Used</div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="recipes-filter-section">
    <div class="filter-header">
        <h2 class="filter-title">All Recipes</h2>
        <span class="results-count"><span id="resultCount"><?php echo count($recipes); ?></span> recipes found</span>
    </div>
    <div class="filter-tabs">
        <div class="ftab active" data-cat="all" onclick="filterRecipes('all', this)">All</div>
        <div class="ftab" data-cat="breakfast" onclick="filterRecipes('breakfast', this)">Breakfast</div>
        <div class="ftab" data-cat="traditional" onclick="filterRecipes('traditional', this)">Traditional</div>
        <div class="ftab" data-cat="steam" onclick="filterRecipes('steam', this)">Steamed</div>
        <div class="ftab" data-cat="snacks" onclick="filterRecipes('snacks', this)">Snacks & Fry</div>
    </div>
</div>

<!-- Recipe Grid -->
<div class="recipes-wrap">
    <div class="recipe-grid" id="recipeGrid">

        <?php foreach ($recipes as $rec):
            $recImg = isset($productImages[$rec['product']]) ? $productImages[$rec['product']] : '';
            $levelClass = ($rec['level'] === 'Medium') ? 'rbadge-amber' : 'rbadge-green';
        ?>
        <div class="rcard" data-cat="<?php echo $rec['category']; ?>" data-id="<?php echo $rec['id']; ?>"
             onclick="openRecipeModal('<?php echo $rec['id']; ?>')" data-name="<?php echo htmlspecialchars(strtolower($rec['name'] . ' ' . $rec['product']), ENT_QUOTES); ?>">

            <!-- Card Image -->
            <div class="rcard-img">
                <?php if ($recImg): ?>
                    <img src="<?php echo htmlspecialchars($recImg); ?>" alt="<?php echo htmlspecialchars($rec['name']); ?>" loading="lazy">
                <?php else: ?>
                    <div class="rcard-img-placeholder">
                        <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="rgba(245,130,31,0.5)" stroke-width="1.2">
                            <path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2z"/>
                            <path d="M8 12h8M12 8v8"/>
                        </svg>
                    </div>
                <?php endif; ?>
                <div class="rcard-cat-chip"><?php echo htmlspecialchars($rec['product']); ?></div>
                <div class="rcard-time-chip">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <?php echo $rec['time']; ?>
                </div>
            </div>

            <!-- Card Body -->
            <div class="rcard-body">
                <div class="rcard-badges">
                    <span class="rbadge <?php echo $levelClass; ?>"><?php echo $rec['level']; ?></span>
                    <span class="rbadge rbadge-blue"><?php echo $rec['serves']; ?></span>
                </div>
                <h3 class="rcard-name"><?php echo htmlspecialchars($rec['name']); ?></h3>
                <p class="rcard-desc"><?php echo htmlspecialchars($rec['desc']); ?></p>
                <div class="rcard-footer">
                    <span class="rcard-calories">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#F5821F" stroke-width="2"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm0 18a8 8 0 1 1 8-8 8 8 0 0 1-8 8zm0-12a4 4 0 0 0-4 4h2a2 2 0 0 1 2-2z"/></svg>
                        <?php echo $rec['calories']; ?>
                    </span>
                    <span class="rcard-cta">
                        View Recipe
                        <span class="rcard-cta-arrow">&#8594;</span>
                    </span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="no-results" id="noResults">
            <div class="no-results-icon">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#F5821F" stroke-width="1.8"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><path d="M8 11h6M11 8v6"/></svg>
            </div>
            <h3>No recipes found</h3>
            <p>Try a different search term or browse all categories.</p>
        </div>
    </div>
</div>

<!-- Recipe Modal -->
<div class="recipe-modal-overlay" id="recipeModalOverlay" onclick="closeRecipeModal(event)">
    <div class="recipe-modal" id="recipeModalBox">
        <button class="modal-close" onclick="closeRecipeModalDirect()">&times;</button>
        <div id="modalContent"></div>
    </div>
</div>

<!-- CTA Section -->
<section class="recipes-cta">
    <div class="recipes-cta-inner">
        <h2>Ready to <span>Cook</span>?</h2>
        <p>Pick your favourite premix and bring authentic Gujarati flavours to your kitchen in minutes. No hassle, just delicious food.</p>
        <a href="product.php" class="modal-btn-primary" style="display:inline-flex; margin: 0 auto;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            Shop All Premixes
        </a>
    </div>
</section>

<script>
// Recipe Data
var recipeData = <?php
$jsData = array();
foreach ($recipes as $r) {
    $img = isset($productImages[$r['product']]) ? $productImages[$r['product']] : '';
    $jsData[] = array(
        'id'          => $r['id'],
        'name'        => $r['name'],
        'product'     => $r['product'],
        'time'        => $r['time'],
        'serves'      => $r['serves'],
        'level'       => $r['level'],
        'level_color' => $r['level_color'],
        'calories'    => $r['calories'],
        'desc'        => $r['desc'],
        'tip'         => $r['tip'],
        'ingredients' => $r['ingredients'],
        'steps'       => $r['steps'],
        'img'         => $img
    );
}
echo json_encode($jsData);
?>;

// Filter
var activeCategory = 'all';
var activeSearch   = '';

function filterRecipes(cat, el) {
    activeCategory = cat;
    var tabs = document.querySelectorAll('.ftab');
    for (var i = 0; i < tabs.length; i++) { tabs[i].classList.remove('active'); }
    if (el) { el.classList.add('active'); }
    applyFilters();
}

function applyHeroSearch() {
    var val = document.getElementById('heroSearchInput').value.trim().toLowerCase();
    activeSearch = val;
    applyFilters();
    var grid = document.getElementById('recipeGrid');
    if (grid) { grid.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
}

document.getElementById('heroSearchInput').addEventListener('keydown', function(e) {
    if (e.keyCode === 13) { applyHeroSearch(); }
});

function applyFilters() {
    var cards = document.querySelectorAll('.rcard');
    var visible = 0;
    for (var i = 0; i < cards.length; i++) {
        var card = cards[i];
        var matchCat = (activeCategory === 'all' || card.getAttribute('data-cat') === activeCategory);
        var name = card.getAttribute('data-name') || '';
        var matchSearch = (activeSearch === '' || name.indexOf(activeSearch) !== -1);
        if (matchCat && matchSearch) {
            card.classList.remove('hidden');
            visible++;
        } else {
            card.classList.add('hidden');
        }
    }
    var countEl = document.getElementById('resultCount');
    if (countEl) { countEl.textContent = visible; }
    var noResults = document.getElementById('noResults');
    if (noResults) { noResults.style.display = visible === 0 ? 'block' : 'none'; }
}

/* Modal */
function openRecipeModal(id) {
    var recipe = null;
    for (var i = 0; i < recipeData.length; i++) {
        if (recipeData[i].id === id) { recipe = recipeData[i]; break; }
    }
    if (!recipe) { return; }

    var imgHtml = recipe.img
        ? '<div class="modal-img-wrap"><img src="' + recipe.img + '" alt="' + escHtml(recipe.name) + '"></div>'
        : '<div class="modal-hero-placeholder"><svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="rgba(245,130,31,0.45)" stroke-width="1.2"><circle cx="12" cy="12" r="10"/><path d="M8 12h8M12 8v8"/></svg></div>';

    var levelClass = (recipe.level === 'Medium') ? 'rbadge-amber' : 'rbadge-green';

    var ingsHtml = '';
    for (var j = 0; j < recipe.ingredients.length; j++) {
        ingsHtml += '<span class="ing-chip">' + escHtml(recipe.ingredients[j]) + '</span>';
    }

    var stepsHtml = '';
    for (var k = 0; k < recipe.steps.length; k++) {
        stepsHtml += '<div class="modal-step"><div class="modal-step-num">' + (k+1) + '</div><div class="modal-step-text">' + escHtml(recipe.steps[k]) + '</div></div>';
    }

    var tipHtml = recipe.tip
        ? '<div class="modal-tip"><div class="modal-tip-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#F5821F" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg></div><div class="modal-tip-text"><strong>Chef\'s Tip: </strong>' + escHtml(recipe.tip) + '</div></div>'
        : '';

    document.getElementById('modalContent').innerHTML =
        imgHtml +
        '<div class="modal-body">' +
            '<div class="modal-product-tag">' + escHtml(recipe.product) + '</div>' +
            '<h2 class="modal-title">' + escHtml(recipe.name) + '</h2>' +
            '<p class="modal-desc">' + escHtml(recipe.desc) + '</p>' +
            '<div class="modal-meta-row">' +
                '<span class="modal-meta-chip"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>' + escHtml(recipe.time) + '</span>' +
                '<span class="modal-meta-chip"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>' + escHtml(recipe.serves) + '</span>' +
                '<span class="modal-meta-chip rbadge ' + levelClass + '">' + escHtml(recipe.level) + '</span>' +
                '<span class="modal-meta-chip"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20z"/></svg>' + escHtml(recipe.calories) + '</span>' +
            '</div>' +
            '<p class="modal-section-title">Ingredients</p>' +
            '<div class="modal-ingredients">' + ingsHtml + '</div>' +
            '<p class="modal-section-title">Step-by-Step Directions</p>' +
            '<div class="modal-steps">' + stepsHtml + '</div>' +
            tipHtml +
            '<div class="modal-actions">' +
                '<a href="product.php" class="modal-btn-primary"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>Buy Premix</a>' +
                '<button class="modal-btn-secondary" onclick="closeRecipeModalDirect()">Close Recipe</button>' +
            '</div>' +
        '</div>';

    document.getElementById('recipeModalOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeRecipeModal(e) {
    if (e.target === document.getElementById('recipeModalOverlay')) {
        closeRecipeModalDirect();
    }
}
function closeRecipeModalDirect() {
    document.getElementById('recipeModalOverlay').classList.remove('open');
    document.body.style.overflow = '';
}

/* Close on Escape key */
document.addEventListener('keydown', function(e) {
    if (e.keyCode === 27) { closeRecipeModalDirect(); }
});

/* ── URL hash auto-expand ── */
(function(){
    var hash = window.location.hash;
    if (hash) { openRecipeModal(hash.replace('#', '')); }
})();

function escHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
</script>

<?php include "footer.php"; ?>
