<?php $page_title = "Feed Supplement Products in Republic of the Congo | Varah";
  $description = "Explore Varah Healthcare's animal feed supplements in Republic of the Congo, from calcium liquid and mineral mixture to poultry and dairy supplements.";
  include('header.php');

  // Names from the Products menu; descriptions from each product page's intro paragraph.
  $products = [
    [
      'name'  => 'Animal Feed Supplements',
      'url'   => 'animal-feed-supplements.php',
      'image' => '../images/animal-feed-supplements.webp',
      'alt'   => 'VARAH animal feed supplement range for cattle and poultry',
      'text'  => 'VARAH HEALTHCARE develops and produces high-quality feed supplements for dairy cattle, poultry, goats, pigs and aquaculture. As a leading animal feed supplements manufacturer in Republic of the Congo, we offer proven, practical formulations that solve the real problems faced on farms every day, backed by an ISO and GMP-certified facility and strict batch testing.',
    ],
    [
      'name'  => 'Dairy Cattle Feed Supplements',
      'url'   => 'dairy-cattle-feed-supplements.php',
      'image' => '../images/dairy-cattle-feed-supplements.webp',
      'alt'   => 'VARAH Mastitis Granules for udder health in dairy cows',
      'text'  => 'Healthy, well-fed cows give more milk, conceive on time and stay productive for longer. VARAH HEALTHCARE develops dairy nutrition that supports every stage of the lactation cycle. As a trusted dairy cattle feed supplements manufacturer in Republic of the Congo, we produce mineral, vitamin, calcium and digestive formulas that help farmers improve milk yield, fat percentage and overall herd health.',
    ],
    [
      'name'  => 'Animal Nutrition Supplements',
      'url'   => 'animal-nutrition-supplements.php',
      'image' => '../images/animal-nutrition-supplements.webp',
      'alt'   => 'VARAH animal nutrition tonic bottles',
      'text'  => 'Even well-fed animals can miss out on vitamins, amino acids and trace minerals that their rations do not fully supply. VARAH HEALTHCARE closes these gaps. As a trusted animal nutrition supplements manufacturer in Republic of the Congo, we produce multivitamins, liver tonics, water-soluble vitamins and amino acid formulas that support immunity, growth, fertility and overall health in livestock and poultry.',
    ],
    [
      'name'  => 'Export Animal Feed Supplements',
      'url'   => 'export-animal-feed-supplements.php',
      'image' => '../images/multivitamin-export.webp',
      'alt'   => 'VARAH Multivitamin H liquid for export',
      'text'  => 'Overseas buyers need products that meet strict quality, labelling and documentation standards. VARAH HEALTHCARE develops feed supplements built for international markets. As a trusted export animal feed supplements manufacturer in Republic of the Congo, we produce multivitamins, energy boosters, minerals and calcium formulas with export-grade packaging and the paperwork needed for smooth customs clearance.',
    ],
    [
      'name'  => 'Private Label Animal Feed Supplements',
      'url'   => 'private-label-animal-feed-supplement.php',
      'image' => '../images/private-label-vitamin-supplement.webp',
      'alt'   => 'VARAH Vitamin Supplement product leaflet',
      'text'  => 'Building your own animal health brand no longer needs a factory or a large team. VARAH HEALTHCARE handles formulation, production and packaging for you. As a trusted private label animal feed supplements manufacturer in Republic of the Congo, we offer a ready portfolio of vitamins, minerals, calcium, liver tonics and growth formulas that can carry your brand name, design and pack sizes.',
    ],
    [
      'name'  => 'Calcium Liquid',
      'url'   => 'calcium-liquid.php',
      'image' => '../images/calcium-liquid.webp',
      'alt'   => 'VARAH Calcium Xtrapower 20 litre can',
      'text'  => 'High-yielding cows and laying birds lose large amounts of calcium every day through milk and eggshells. VARAH HEALTHCARE develops liquid calcium that replaces it quickly. As a trusted calcium liquid manufacturer in Republic of the Congo, we produce standard and chelated calcium formulas with phosphorus, magnesium and vitamin D3 that support milk yield, strong bones and healthy calving.',
    ],
    [
      'name'  => 'Livestock Feed Supplements',
      'url'   => 'livestock-feed-supplements.php',
      'image' => '../images/livestock-feed-supplements.webp',
      'alt'   => 'VARAH Calcium Granules for livestock',
      'text'  => 'Cattle, buffaloes, goats, sheep and pigs all need balanced nutrition to stay healthy and productive. VARAH HEALTHCARE develops supplements for every type of livestock. As a trusted livestock feed supplements manufacturer in Republic of the Congo, we produce calcium granules, mineral, vitamin and digestive formulas that support growth, fertility, milk yield and resistance to disease across the herd.',
    ],
    [
      'name'  => 'Chick Feed Supplements',
      'url'   => 'chick-feed-supplements.php',
      'image' => '../images/chick-feed-supplements.webp',
      'alt'   => 'VARAH Water Soluble Vitamin B-Complex for chicks',
      'text'  => 'The first few weeks decide how well a flock performs for the rest of its life. VARAH HEALTHCARE develops early-stage nutrition that helps chicks settle in quickly and grow evenly. As a trusted chick feed supplements manufacturer in Republic of the Congo, we produce water-soluble vitamins, electrolytes, acidifiers and immunity boosters that reduce early mortality and build healthy, uniform flocks.',
    ],
    [
      'name'  => 'Poultry Feed Supplements',
      'url'   => 'poultry-feed-supplements.php',
      'image' => '../images/poultry-feed-supplements.webp',
      'alt'   => 'VARAH Vitamin Supplement liquid for poultry',
      'text'  => 'Profitable poultry farming depends on fast, healthy growth and steady egg production. VARAH HEALTHCARE develops nutrition for broilers, layers and breeders at every stage. As a trusted poultry feed supplements manufacturer in Republic of the Congo, we produce vitamin, mineral, calcium and liver support formulas that help farmers improve weight gain, egg quality and flock immunity.',
    ],
    [
      'name'  => 'Growth Promoter Supplements',
      'url'   => 'growth-promoter-supplements.php',
      'image' => '../images/growth-promoter-supplements.webp',
      'alt'   => 'VARAH Growth Promoter liquid premix',
      'text'  => 'Faster growth means earlier market weight, lower feed costs and better returns for farmers. VARAH HEALTHCARE develops supplements that support growth naturally. As a trusted growth promoter supplements manufacturer in Republic of the Congo, we produce liquid premixes with vitamins, amino acids, minerals and herbal extracts that improve appetite, feed conversion and weight gain in livestock and poultry.',
    ],
    [
      'name'  => 'Mineral Mixture',
      'url'   => 'mineral-mixture.php',
      'image' => '../images/mineral-mixture.webp',
      'alt'   => 'VARAH Mineral Mixture buckets',
      'text'  => 'Most farm rations lack the calcium, phosphorus and trace minerals that animals need to stay healthy and productive. VARAH HEALTHCARE fills this gap with balanced formulas. As a trusted mineral mixture manufacturer in Republic of the Congo, we produce chelated and standard mineral powders that support milk yield, fertility, bone strength and growth in cattle, buffaloes, goats and poultry.',
    ],
    [
      'name'  => 'Cattle and Poultry Feed Supplements',
      'url'   => 'cattle-and-poultry-feed.php',
      'image' => '../images/cattle.webp',
      'alt'   => 'VARAH cattle and poultry feed supplements',
      'text'  => 'VARAH HEALTHCARE, a cattle and poultry feed supplement manufacturer in Republic of the Congo, is pleased to provide premium formulas for these animals. As one of the most trustworthy companies in the sector, we are committed to providing high-quality, secure, and efficient goods that improve animals\' general health and productivity.',
    ],
    [
      'name'  => 'Contract Manufacturing of Animal Feed Supplements',
      'url'   => 'contract-manufacturer-of-animal-feed-supplement.php',
      'image' => '../images/mid2.webp',
      'alt'   => 'VARAH contract manufacturing of animal feed supplements',
      'text'  => 'A famous contract manufacturer of animal feed supplements in Republic of the Congo, VARAH HEALTHCARE offers customized formulas for pets, cattle, poultry, and aquaculture. As a trustworthy contract supplier of animal feed supplements in Republic of the Congo, we guarantee each product\'s efficacy, safety, and quality, promoting animal health and enhancing performance.',
    ],
  ];
?>

  <style>
    .vps-section{margin-top:0;padding:60px 20px 70px;background:#f8f9fa}
    .vps-inner{max-width:1200px;margin:0 auto}
    .vps-head{text-align:center;max-width:760px;margin:0 auto 40px}
    .vps-head h1{font-size:2.2rem;font-weight:800;color:#00a99d;margin-bottom:12px}
    .vps-head p{font-size:1.05rem;line-height:1.7;color:#555;margin:0}
    .vps-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:26px}
    .vps-card{display:flex;flex-direction:column;background:#fff;border:1px solid #e6eef0;border-radius:14px;overflow:hidden;transition:transform .2s,box-shadow .2s}
    .vps-card:hover{transform:translateY(-4px);box-shadow:0 12px 28px rgba(0,174,183,.15)}
    .vps-card-img{display:block;aspect-ratio:7/5;background:#fff;border-bottom:1px solid #eef3f4}
    .vps-card-img img{width:100%;height:100%;object-fit:contain;padding:12px}
    .vps-card-body{display:flex;flex-direction:column;flex:1;padding:20px 22px 24px}
    .vps-card-body h2{font-size:1.2rem;font-weight:700;color:#212529;margin-bottom:10px}
    .vps-card-body h2 a{color:inherit;text-decoration:none}
    .vps-card-body h2 a:hover{color:#008c95}
    .vps-card-body p{font-size:.95rem;line-height:1.65;color:#555;margin-bottom:18px}
    .vps-card-link{margin-top:auto;align-self:flex-start;display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:8px;background:linear-gradient(135deg,#00aeb7 0%,#00a99d 100%);color:#fff;font-weight:600;font-size:.95rem;text-decoration:none}
    .vps-card-link:hover{background:#008c95;color:#fff}
    @media (max-width:768px){.vps-section{padding:40px 16px 50px}.vps-head h1{font-size:1.7rem}.vps-grid{grid-template-columns:1fr}}
  </style>

  <section class="vps-section">
    <div class="vps-inner">
      <div class="vps-head">
        <h1>Our Products in Republic of the Congo</h1>
        <p>Our Products are available in 100ml 300ml 500ml and 1Liter for liquids and 500gm 1kg 5kg 20kg for powder</p>
      </div>

      <div class="vps-grid">
        <?php foreach ($products as $product): ?>
          <article class="vps-card">
            <a href="<?php echo $product['url']; ?>" class="vps-card-img">
              <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['alt']); ?>" title="<?php echo htmlspecialchars($product['name']); ?>" width="700" height="500" loading="lazy">
            </a>
            <div class="vps-card-body">
              <h2><a href="<?php echo $product['url']; ?>"><?php echo htmlspecialchars($product['name']); ?></a></h2>
              <p><?php echo htmlspecialchars($product['text']); ?></p>
              <a href="<?php echo $product['url']; ?>" class="vps-card-link" title="<?php echo htmlspecialchars($product['name']); ?>">View Details <i class="fas fa-arrow-right"></i></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php include('footer.php') ?>
