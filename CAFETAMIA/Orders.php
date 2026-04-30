<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cafe Tamia — Order</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=League+Spartan:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --gold: #c9a84c;
      --gold-light: #e8c96a;
      --bg: #0a0a0a;
      --surface: #111111;
      --surface2: #1a1a1a;
      --border: rgba(201,168,76,0.2);
      --text: #f0ebe3;
      --muted: #888;
    }

    body {
      font-family: 'League Spartan', sans-serif;
      background-color: var(--bg);
      color: var(--text);
      min-height: 100vh;
    }

    /* ── HEADER ── */
    header {
      text-align: center;
      padding: 48px 20px 20px;
      border-bottom: 1px solid var(--border);
    }
    header .wordmark {
      font-family: 'Cormorant Garamond', serif;
      font-size: clamp(2.2rem, 5vw, 3.5rem);
      font-style: italic;
      color: var(--gold);
      letter-spacing: 0.04em;
    }
    header nav {
      margin-top: 18px;
    }
    header nav a {
      color: var(--muted);
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 600;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      transition: color 0.2s;
    }
    header nav a:hover { color: var(--gold); }

    /* ── SECTION TITLES ── */
    .section-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: clamp(1.8rem, 4vw, 2.6rem);
      font-style: italic;
      color: var(--text);
      text-align: center;
      margin: 56px auto 6px;
    }
    .sub-title {
      display: block;
      width: fit-content;
      margin: 0 auto 28px;
      font-size: 0.75rem;
      font-weight: 700;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--gold);
      padding-bottom: 6px;
      border-bottom: 1px solid var(--gold);
    }

    /* ── MENU GRID ── */
    .menu-items {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 18px;
      padding: 0 16px 40px;
    }
    .menu-item {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 10px;
      width: 175px;
      padding: 14px 12px;
      text-align: center;
      transition: transform 0.22s ease, box-shadow 0.22s ease;
    }
    .menu-item:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 24px rgba(201,168,76,0.12);
    }
    .menu-item img {
      width: 100%;
      aspect-ratio: 1/1;
      object-fit: cover;
      border-radius: 7px;
      margin-bottom: 10px;
    }
    .menu-item h4 {
      font-size: 0.88rem;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 4px;
      line-height: 1.3;
    }
    .menu-item .price {
      font-size: 0.92rem;
      color: var(--gold);
      font-weight: 700;
      margin-bottom: 10px;
    }
    .btn-add {
      width: 100%;
      padding: 7px 0;
      border-radius: 5px;
      border: none;
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.06em;
      cursor: pointer;
      transition: background 0.2s;
    }
    .btn-add.add    { background: var(--gold); color: #000; margin-bottom: 5px; }
    .btn-add.add:hover { background: var(--gold-light); }
    .btn-add.cancel { background: var(--surface2); color: var(--muted); border: 1px solid #333; }
    .btn-add.cancel:hover { background: #2a2a2a; color: #ccc; }

    /* ── INLINE SUBTITLE INSIDE MENU-ITEMS ── */
    .inline-subtitle {
      width: 100%;
      text-align: center;
      padding: 10px 0 4px;
    }
    .inline-subtitle span {
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--gold);
      border-bottom: 1px solid var(--gold);
      padding-bottom: 3px;
    }

    /* ── ORDER SUMMARY ── */
    .cart-section {
      max-width: 560px;
      margin: 40px auto 60px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 28px 28px 32px;
    }
    .cart-section h2 {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.7rem;
      font-style: italic;
      color: var(--gold);
      text-align: center;
      margin-bottom: 20px;
    }
    #receipt {
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 14px 16px;
      min-height: 72px;
      margin-bottom: 20px;
    }
    #orderList { list-style: none; }
    #orderList li {
      display: flex;
      justify-content: space-between;
      padding: 6px 0;
      border-bottom: 1px solid rgba(255,255,255,0.06);
      font-size: 0.9rem;
      color: var(--text);
    }
    #totalPrice {
      text-align: right;
      font-size: 1rem;
      font-weight: 700;
      color: var(--gold);
      margin-top: 10px;
    }
    .empty-msg {
      text-align: center;
      color: var(--muted);
      font-size: 0.88rem;
      padding: 10px 0;
    }

    /* ── FORM ── */
    .order-form { display: flex; flex-direction: column; gap: 10px; }
    .order-form label {
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 2px;
    }
    .order-form input {
      background: var(--bg);
      border: 1px solid #2e2e2e;
      border-radius: 6px;
      padding: 11px 14px;
      font-size: 0.95rem;
      color: var(--text);
      font-family: 'League Spartan', sans-serif;
      transition: border-color 0.2s;
      width: 100%;
    }
    .order-form input:focus {
      outline: none;
      border-color: var(--gold);
    }
    .order-form input::placeholder { color: #444; }

    .field-group { display: flex; flex-direction: column; gap: 3px; }

    /* ── ORDER SUMMARY CARD (shown before payment) ── */
    #summaryCard {
      display: none;
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 16px;
      margin-bottom: 14px;
      font-size: 0.88rem;
    }
    #summaryCard p { margin: 4px 0; color: var(--text); }
    #summaryCard strong { color: var(--gold); }

    /* ── BUTTONS ── */
    .btn-review {
      width: 100%;
      padding: 13px;
      background: var(--surface2);
      color: var(--text);
      border: 1px solid #333;
      border-radius: 7px;
      font-size: 0.95rem;
      font-weight: 700;
      letter-spacing: 0.06em;
      cursor: pointer;
      transition: background 0.2s;
      margin-top: 6px;
    }
    .btn-review:hover { background: #252525; }

    .btn-pay {
      width: 100%;
      padding: 14px;
      background: var(--gold);
      color: #000;
      border: none;
      border-radius: 7px;
      font-size: 1rem;
      font-weight: 700;
      letter-spacing: 0.07em;
      cursor: pointer;
      transition: background 0.2s, transform 0.15s;
      margin-top: 4px;
      display: none;
    }
    .btn-pay:hover { background: var(--gold-light); transform: translateY(-1px); }
    .btn-pay:active { transform: translateY(0); }

    .btn-edit {
      width: 100%;
      padding: 9px;
      background: transparent;
      color: var(--muted);
      border: 1px solid #2a2a2a;
      border-radius: 7px;
      font-size: 0.82rem;
      font-weight: 600;
      cursor: pointer;
      transition: color 0.2s;
      display: none;
      margin-top: 4px;
    }
    .btn-edit:hover { color: var(--text); }

    .error-msg {
      color: #e05c5c;
      font-size: 0.82rem;
      text-align: center;
      display: none;
    }

    /* ── FOOTER ── */
    footer {
      text-align: center;
      padding: 24px;
      border-top: 1px solid var(--border);
      color: var(--muted);
      font-size: 0.82rem;
    }
    footer a { color: var(--muted); text-decoration: none; transition: color 0.2s; }
    footer a:hover { color: var(--gold); }
  </style>
</head>
<body>

<header>
  <div class="wordmark">Cafe Tamia</div>
  <nav><a href="index.html">← Back to Home</a></nav>
</header>

<!-- NON-COFFEE -->
<h1 class="section-title">Non-Coffee</h1>
<span class="sub-title">Mug Favourites</span>
<div class="menu-items" id="menuItems"></div>

<!-- COFFEE -->
<h1 class="section-title">Coffee Based</h1>
<span class="sub-title">Mug Favourites</span>
<div class="menu-items" id="coffeeMenuItems"></div>

<!-- FOOD -->
<h1 class="section-title">Food</h1>
<span class="sub-title">Kitchen Picks</span>
<div class="menu-items" id="foodMenuItems"></div>

<!-- ORDER SUMMARY + FORM -->
<section class="cart-section">
  <h2>🧾 Order Summary</h2>
  <div id="receipt">
    <p class="empty-msg" id="emptyMsg">Your order is empty.</p>
    <ul id="orderList"></ul>
    <p id="totalPrice" style="display:none;">Total: ₱0</p>
  </div>

  <div class="order-form" id="orderForm">
    <div class="field-group">
      <label>Full Name</label>
      <input type="text" id="custName" placeholder="e.g. Maria Santos" required />
    </div>
    <div class="field-group">
      <label>Delivery Address</label>
      <input type="text" id="custAddress" placeholder="Street, Barangay, City" required />
    </div>
    <div class="field-group">
      <label>Contact Number</label>
      <input type="text" id="custContact" placeholder="09XX XXX XXXX" required />
    </div>

    <p class="error-msg" id="errorMsg">Please fill in all fields and add at least one item.</p>

    <button class="btn-review" onclick="reviewOrder()">Review Order</button>
  </div>

  <!-- Shown after review -->
  <div id="summaryCard"></div>
  <button class="btn-pay" id="btnPay" onclick="goToPayMongo()">💳 Pay via PayMongo</button>
  <button class="btn-edit" id="btnEdit" onclick="editOrder()">Edit Order</button>
</section>

<footer>
  <a href="index.php">← Back to Home</a>
  <p style="margin-top:8px;">© 2025 Cafe Tamia. All rights reserved.</p>
</footer>

<script>
  const nonCoffeeData = [
    { name: "Chocolate Latte", price: 95, img: "chocolatte.jpg" },
    { name: "Matcha Latte", price: 95, img: "matchalattehot.jpg" },
    { name: "OVER ICE", type: "subtitle" },
    { name: "Chocolate Bliss Latte", price: 120, img: "chocolateblisslatte.jpg" },
    { name: "Strawberry Bliss Latte", price: 120, img: "strawberryblisslatte.jpg" },
    { name: "Blueberry Bliss Latte", price: 120, img: "BlueberryBlissLatte.jpg" },
    { name: "Caramel Bliss Latte", price: 120, img: "caramelblisslatte.jpg" },
    { name: "Chocoberry Bliss Latte", price: 125, img: "chocoberry.jpg" },
    { name: "Chocolate Cream Top", price: 135, img: "chococreamtop.jpg" },
    { name: "Strawberry Cream Top", price: 135, img: "strawberrycreamtop.jpg" },
    { name: "Blueberry Cream Top", price: 135, img: "blueberrycreamtop.jpg" },
    { name: "Caramel Cream Top", price: 135, img: "caramelcreamtop.jpg" },
    { name: "OVER ICE MATCHA SERIES", type: "subtitle" },
    { name: "Ube Matcha", price: 135, img: "ubematcha.jpg" },
    { name: "Matcha Latte", price: 125, img: "bothmatcha.jpg" },
    { name: "Vanilla Matcha", price: 130, img: "bothmatcha.jpg" },
    { name: "Matcha Berry", price: 135, img: "matchaberry.jpg" },
    { name: "Matcha Cookie", price: 135, img: "MatchaCookie.jpg" },
    { name: "Matcha Cream Top", price: 135, img: "matchacreamtop.jpg" },
    { name: "Dirty Matcha", price: 140, img: "dirtymatcha.jpg" }
  ];

  const coffeeData = [
    { name: "Americano", price: 85, img: "amerikano.jpg" },
    { name: "Caffe Latte", price: 95, img: "cafelatte.jpg" },
    { name: "Spanish Latte", price: 110, img: "spanishlatte.jpg" },
    { name: "Caffe Mocha", price: 115, img: "cafemocha.jpg" },
    { name: "Hazelnut Latte", price: 115, img: "hazelnut.jpg" },
    { name: "Caramel Macchiato", price: 115, img: "caramelmacchiatto.jpg" },
    { name: "White Chocolate Mocha", price: 115, img: "whitechocolatemocha.jpg" },
    { name: "Macadamia Latte", price: 115, img: "macadamia.jpg" },
    { name: "OVER ICE", type: "subtitle" },
    { name: "Biscoff Latte", price: 159, img: "BiscofLatte.jpg" },
    { name: "Ube Espresso Latte", price: 135, img: "ubeespressolatte.jpg" },
    { name: "Americano", price: 99, img: "OverIceAmericano.jpg" },
    { name: "Tiramisu Latte", price: 185, img: "TiramisuLatte.jpg" },
    { name: "Caffe Latte", price: 120, img: "caffelatteiced.jpg" },
    { name: "Spanish Latte", price: 125, img: "spanishlatteiced.jpg" },
    { name: "Hazelnut", price: 130, img: "caffelatteiced.jpg" },
    { name: "Caramel Macchiato", price: 130, img: "caramelmacchiato.jpg" },
    { name: "Mocha", price: 130, img: "mocha.jpg" },
    { name: "White Chocolate Mocha", price: 130, img: "caffelatteiced.jpg" },
    { name: "Macadamia Latte", price: 130, img: "caffelatteiced.jpg" },
    { name: "Salted Caramel", price: 130, img: "caffelatteiced.jpg" },
    { name: "Sea Salt Latte", price: 130, img: "seasaltlatte.jpg" },
    { name: "Caramel Macchiato Cream Top", price: 145, img: "caramelmachiattocreamtop.jpg" },
    { name: "Mocha Cream Top", price: 145, img: "mochacreamtop.jpg" }
  ];

  const foodData = [
    { name: "Carbonara Delight", price: 120, img: "CarbonaraDelight.jpg" },
    { name: "Club Reloaded", price: 120, img: "ClubReloaded.jpg" },
    { name: "Musubi Luncheon Meal", price: 120, img: "Musubi Luncheon Meal.jpg" },
    { name: "Potato Fries", price: 120, img: "Potato Fries.jpg" },
    { name: "Savory Sesame Garden", price: 125, img: "Savory Sesame Garden.jpg" },
    { name: "Potato Wedges", price: 135, img: "Potato Wedges.jpg" },
    { name: "Ultimate BLT", price: 135, img: "Ultimate BLT.jpg" },
    { name: "Salad", price: 135, img: "Salad.jpg" }
  ];

  let orders = [];
  let total = 0;

  function renderMenu(menuData, containerId) {
    const container = document.getElementById(containerId);
    menuData.forEach(item => {
      if (item.type === "subtitle") {
        const wrap = document.createElement("div");
        wrap.className = "inline-subtitle";
        wrap.innerHTML = `<span>${item.name}</span>`;
        container.appendChild(wrap);
      } else {
        const div = document.createElement("div");
        div.className = "menu-item";
        div.innerHTML = `
          <img src="${item.img}" alt="${item.name}" onerror="this.style.background='#1a1a1a';this.removeAttribute('src')">
          <h4>${item.name}</h4>
          <p class="price">₱${item.price}</p>
          <button class="btn-add add" onclick="addToCartItem('${item.name}', ${item.price})">+ Add</button>
          <button class="btn-add cancel" onclick="cancelOrderItem('${item.name}', ${item.price})">Remove</button>
        `;
        container.appendChild(div);
      }
    });
  }

  renderMenu(nonCoffeeData, "menuItems");
  renderMenu(coffeeData, "coffeeMenuItems");
  renderMenu(foodData, "foodMenuItems");

  function addToCartItem(name, price) {
    orders.push({ name, price });
    total += price;
    updateOrderSummary();
    resetReview();
  }

  function cancelOrderItem(name, price) {
    const i = orders.findLastIndex(o => o.name === name && o.price === price);
    if (i !== -1) { orders.splice(i, 1); total -= price; updateOrderSummary(); resetReview(); }
  }

  function updateOrderSummary() {
    const list = document.getElementById("orderList");
    const totalEl = document.getElementById("totalPrice");
    const emptyMsg = document.getElementById("emptyMsg");

    list.innerHTML = "";
    if (orders.length === 0) {
      emptyMsg.style.display = "block";
      totalEl.style.display = "none";
    } else {
      emptyMsg.style.display = "none";
      totalEl.style.display = "block";
      // Group same items
      const grouped = {};
      orders.forEach(o => {
        const key = `${o.name}||${o.price}`;
        grouped[key] = (grouped[key] || 0) + 1;
      });
      Object.entries(grouped).forEach(([key, qty]) => {
        const [name, price] = key.split("||");
        const li = document.createElement("li");
        li.innerHTML = `<span>${qty > 1 ? `${qty}× ` : ""}${name}</span><span>₱${Number(price) * qty}</span>`;
        list.appendChild(li);
      });
      totalEl.textContent = `Total: ₱${total}`;
    }
  }

  function resetReview() {
    document.getElementById("summaryCard").style.display = "none";
    document.getElementById("btnPay").style.display = "none";
    document.getElementById("btnEdit").style.display = "none";
    document.getElementById("orderForm").style.display = "flex";
    document.getElementById("errorMsg").style.display = "none";
  }

  function reviewOrder() {
    const name    = document.getElementById("custName").value.trim();
    const address = document.getElementById("custAddress").value.trim();
    const contact = document.getElementById("custContact").value.trim();

    if (!name || !address || !contact || orders.length === 0) {
      document.getElementById("errorMsg").style.display = "block";
      return;
    }

    document.getElementById("errorMsg").style.display = "none";

    // Grouped order text
    const grouped = {};
    orders.forEach(o => {
      const key = `${o.name}||${o.price}`;
      grouped[key] = (grouped[key] || 0) + 1;
    });
    const orderLines = Object.entries(grouped)
      .map(([key, qty]) => { const [n, p] = key.split("||"); return `${qty > 1 ? qty + "× " : ""}${n} — ₱${Number(p) * qty}`; })
      .join("<br>");

    const card = document.getElementById("summaryCard");
    card.innerHTML = `
      <p><strong>Name:</strong> ${name}</p>
      <p><strong>Address:</strong> ${address}</p>
      <p><strong>Contact:</strong> ${contact}</p>
      <hr style="border-color:var(--border);margin:10px 0;">
      <p>${orderLines}</p>
      <p style="margin-top:10px;font-weight:700;color:var(--gold);">Total: ₱${total}</p>
    `;
    card.style.display = "block";

    document.getElementById("orderForm").style.display = "none";
    document.getElementById("btnPay").style.display = "block";
    document.getElementById("btnEdit").style.display = "block";
  }

  function editOrder() {
    document.getElementById("summaryCard").style.display = "none";
    document.getElementById("btnPay").style.display = "none";
    document.getElementById("btnEdit").style.display = "none";
    document.getElementById("orderForm").style.display = "flex";
  }

  function goToPayMongo() {
    const name    = document.getElementById("custName").value.trim();
    const address = document.getElementById("custAddress").value.trim();
    const contact = document.getElementById("custContact").value.trim();

    // Build grouped order for passing to checkout
    const grouped = {};
    orders.forEach(o => {
      const key = `${o.name}||${o.price}`;
      grouped[key] = (grouped[key] || 0) + 1;
    });

    const lineItems = Object.entries(grouped).map(([key, qty]) => {
      const [itemName, price] = key.split("||");
      return { name: itemName, price: Number(price), qty };
    });

    // Store in sessionStorage for the PHP checkout page
    sessionStorage.setItem("ct_customer", JSON.stringify({ name, address, contact }));
    sessionStorage.setItem("ct_items", JSON.stringify(lineItems));
    sessionStorage.setItem("ct_total", total);

    // Build query string as fallback
    const params = new URLSearchParams({
      name, address, contact,
      items: JSON.stringify(lineItems),
      total
    });

    window.location.href = `create-checkout-session-paymongo.php?${params.toString()}`;
  }
</script>

</body>
</html>
