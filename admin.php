<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ajouter un produit — Coumba Boutique</title>
  <link rel="stylesheet" href="css/boutique.css">


     <header class="header">
        <div class="container">
          <div class="debut">
            <div class="logo">
                <img src="images/logo.webp" alt="">
            </div>
            <div class="menu">
                <ul>
                    <li><a href="shop.html">Acceuil</a></li>
                    <li><a href="connexion.php">Connexion</a></li>
                    <!-- <li><a href="">Page admin</a></li> -->
                    <li><a href="boutique.html">Deconnexion</a></li>
                </ul>
            </div>
          </div>
            
        </div>
    </header>



 <style>
    :root{
      --bg: #f9f9fb;
      --card: #fff;
      --border: #e6e6ea;
      --primary: #5B8DA8;
      --accent: #F0C75E;
      --radius: 12px;
      --shadow: 0 8px 28px rgba(0,0,0,0.06);
      font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    *{box-sizing:border-box}x
    body{
      margin:0;
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      background:var(--bg);
      color:#222;
      padding:24px;
    }

    .form-container{
      width:100%;
      max-width:520px;
      background:var(--card);
      border-radius:var(--radius);
      padding:32px;
      box-shadow:var(--shadow);
    }

    h2{margin:0 0 18px 0;font-size:1.4rem;color:#111;text-align:center}

    label{display:block;font-weight:600;margin-bottom:6px;color:#333;font-size:0.95rem}
    .field{margin-bottom:16px}

    input[type="text"],
    input[type="number"],
    select,
    input[type="file"]{
      width:100%;
      padding:10px 12px;
      border-radius:10px;
      border:1px solid var(--border);
      font-size:1rem;
      background:transparent;
    }

    input[type="number"]::-webkit-outer-spin-button,
    input[type="number"]::-webkit-inner-spin-button{ -webkit-appearance:none; margin:0; }

    .help{
      font-size:0.85rem;
      color:#666;
      margin-top:6px;
    }

    .img-preview{
      width:100%;
      height:220px;
      border-radius:10px;
      overflow:hidden;
      background:linear-gradient(180deg,#f4f6f7,#eef2f3);
      display:flex;
      align-items:center;
      justify-content:center;
      border:1px dashed var(--border);
      margin-top:10px;
    }
    .img-preview img{width:100%;height:100%;object-fit:cover;display:block}

    .actions{margin-top:20px}
    button{
      width:100%;
      padding:12px 14px;
      border-radius:10px;
      border:none;
      background:linear-gradient(90deg,var(--primary),var(--accent));
      color:#fff;
      font-weight:700;
      font-size:1rem;
      cursor:pointer;
    }
    button:active{transform:translateY(1px)}

    @media (max-width:480px){
      .img-preview{height:160px}
      .form-container{padding:20px}
    }
  </style>
</head>
<body>

  <form class="form-container" method="post" action="ajouter.php" enctype="multipart/form-data" id="productForm" novalidate>
    <h2>Ajouter un produit</h2>

    <div class="field">
      <label for="nom">Nom du produit</label>
      <input type="text" id="nom" name="titre" placeholder="Ex. Bracelet perles" required>
    </div>

    <div class="field">
      <label for="type">Type de produit</label>
      <select id="type" name="type" required>
        <option value="">-- Choisir un type --</option>
        <option value="bijoux">Bijoux</option>
        <option value="vetement">Vêtement</option>
        <option value="autre">Autre</option>
      </select>
    </div>

    <div class="field">
      <label for="prix">Prix (CFA ou €)</label>
      <input type="number" id="prix" name="prix" step="0.01" placeholder="Ex. 29.99" required>
    </div>

    <div class="field">
      <label for="image">Image du produit <small style="font-weight:600">(obligatoire)</small></label>
      <input type="file" id="image" name="image" accept="image/png, image/jpeg, image/webp, image/gif" required>
      <div class="help">Formats acceptés : JPG, PNG, WEBP, GIF — Taille max : 2 MB</div>

      <div class="img-preview" id="preview">
        <!-- aperçu s'affichera ici -->
        <svg width="68" height="68" viewBox="0 0 24 24" fill="none" aria-hidden>
          <path d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z" stroke="#c8c8cc" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M8 11l3 3 5-6" stroke="#c8c8cc" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
    </div>

    <div class="actions">
      <button type="submit">Ajouter</button>
    </div>
  </form>

  <script>
    (function(){
      const input = document.getElementById('image');
      const preview = document.getElementById('preview');
      const maxBytes = 2 * 1024 * 1024; // 2 MB

      input.addEventListener('change', (ev) => {
        const file = ev.target.files && ev.target.files[0];
        if (!file) {
          // reset preview
          preview.innerHTML = `<svg width="68" height="68" viewBox="0 0 24 24" fill="none" aria-hidden>
            <path d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z" stroke="#c8c8cc" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M8 11l3 3 5-6" stroke="#c8c8cc" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>`;
          return;
        }

        // type validation
        if (!file.type.startsWith('image/')) {
          alert('Veuillez choisir un fichier image (jpg, png, webp, gif).');
          input.value = '';
          input.dispatchEvent(new Event('change'));
          return;
        }

        // size validation
        if (file.size > maxBytes) {
          alert('Image trop grande — taille maximale : 2 MB.');
          input.value = '';
          input.dispatchEvent(new Event('change'));
          return;
        }

        // show preview
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.innerHTML = <img src="${e.target.result}" alt="Aperçu de l'image du produit">;
        };
        reader.readAsDataURL(file);
      });

      // (optionnel) front-end simple validation avant submit
      document.getElementById('productForm').addEventListener('submit', function(e){
        // HTML required attributes gèrent la plupart des validations.
        // Ici on s'assure que l'image est toujours valide (par sécurité UX).
        const f = input.files && input.files[0];
        if (!f) {
          e.preventDefault();
          alert('Veuillez sélectionner une image pour le produit.');
          return;
        }
        if (!f.type.startsWith('image/') || f.size > maxBytes) {
          e.preventDefault();
          alert('Image invalide. Vérifiez le format et la taille (≤ 2 MB).');
          return;
        }
        // le formulaire est soumis normalement; côté serveur tu traiteras $_FILES['image'].
      });
    })();
  </script>





  
  </style>
</head>
<body>

<br><br>






</body>
</html>