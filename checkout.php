<?php
session_start();
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Checkout — Bloomé</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
  body {
    font-family:'Poppins',sans-serif;
    background:#fff6f1;
    margin:0;
    padding:0;
    color:#333;
  }
  .wrap {
    max-width:820px;
    margin:40px auto;
    background:#fff;
    border-radius:12px;
    padding:28px;
    box-shadow:0 8px 24px rgba(0,0,0,0.06);
  }
  h1 {
    color:#58725d;
    text-align:center;
    margin-bottom:18px;
  }

  /* PRODUCT TABLE — ALIGN FIXED */
  .cart-table {
    width:100%;
    border-collapse:collapse;
    margin-bottom:18px;
  }
  .cart-table thead th {
    text-align:left;
    font-weight:600;
    padding:6px 0;
    border-bottom:1px solid rgba(0,0,0,0.06);
  }
  .cart-table td {
    padding:8px 0;
    border-bottom:1px solid rgba(0,0,0,0.04);
    vertical-align:middle;
  }
  .cart-table td:nth-child(2),
  .cart-table td:nth-child(3) {
    text-align:center;
    width:110px;
  }

  form .row {
    display:flex;
    gap:12px;
    margin-bottom:12px;
  }
  label {
    display:block;
    font-size:14px;
    color:#555;
    margin-bottom:6px;
  }
  input,select,textarea {
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #e6e6e6;
    font-size:14px;
    box-sizing:border-box;
  }
  textarea { min-height:90px; resize:vertical; }
  .two { flex:1; }

  .summary {
    margin-top:18px;
    padding:16px;
    background:#f7f3f1;
    border-radius:8px;
  }
  .btn {
    background:#6aa84f;
    color:#fff;
    padding:12px 18px;
    border-radius:8px;
    border:0;
    cursor:pointer;
    font-weight:600;
  }
  .btn:disabled { opacity:.6; cursor:not-allowed; }

  .msg { margin-top:12px; color:#b13a3a; }
  .row-center { display:flex; justify-content:center; margin-top:16px; }

  /* small responsive tweak */
  @media (max-width:720px){
    .row { flex-direction:column; }
    .cart-table td:nth-child(2), .cart-table td:nth-child(3) { text-align:left; width:auto; }
  }
</style>
</head>

<body>
<div class="wrap">

    <h1>Complete Checkout</h1>

    <!-- PRODUCT PREVIEW -->
    <div id="cartPreview"></div>

    <form id="checkoutForm">

      <div class="row">
        <div class="two">
          <label>Full name</label>
          <input id="name" placeholder="Your full name">
        </div>
        <div class="two">
          <label>Phone</label>
          <input id="phone" placeholder="01x-xxxxxxx">
        </div>
      </div>

      <label>Delivery address</label>
      <textarea id="address" rows="3" placeholder="Street, postcode, city, state"></textarea>

      <div class="row" style="margin-top:10px">
        <div class="two">
          <label>Shipping Region</label>
          <select id="region">
            <option value="west">West Malaysia (+RM8)</option>
            <option value="east">East Malaysia (+RM12)</option>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="two">
          <label>Payment method</label>
          <select id="payment">
            <option value="COD">Cash on Delivery</option>
            <option value="online">Online Banking</option>
            <option value="Card">Credit/Debit Card</option>
          </select>
        </div>
      </div>

      <label>Voucher code</label>
      <input id="voucher" placeholder="Enter voucher (e.g. NEW20)" oninput="onVoucherInput()">

      <!-- SUMMARY -->
      <div class="summary">
        <div id="summaryTotal" style="font-weight:600;">Total: RM0.00</div>
        <small id="summaryNote" style="color:#666;"></small>
      </div>

      <div class="row-center">
        <button id="payBtn" class="btn" type="button">Pay & Place Order</button>
      </div>

      <div class="msg" id="message"></div>

    </form>
</div>

<script>
// ---------- LOAD CART ----------
const cart = JSON.parse(localStorage.getItem('bloome_cart') || '[]');

// globals
let baseTotal = 0;
let shippingFee = 8;           // default
let voucherDiscount = 0;
let finalTotal = 0;

const summaryTotal = document.getElementById("summaryTotal");
const summaryNote = document.getElementById("summaryNote");
const cartPreview = document.getElementById("cartPreview");
const regionEl = document.getElementById("region");
const voucherEl = document.getElementById("voucher");

// Render product table (aligned)
function renderCart() {
    if (!cart.length) {
        cartPreview.innerHTML = `<p style="text-align:center;color:#666;">Your cart is empty.</p>`;
        baseTotal = 0;
        updateTotalDisplay();
        document.getElementById('payBtn').disabled = true;
        return;
    }

    let html = `
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                </tr>
            </thead>
            <tbody>
    `;

    baseTotal = 0;

    cart.forEach(item => {
        // ensure we show price with two decimals, qty properly
        html += `
            <tr>
                <td>${escapeHtml(item.name)}</td>
                <td>RM${Number(item.price).toFixed(2)}</td>
                <td>${Number(item.quantity)}</td>
            </tr>
        `;
        baseTotal += Number(item.price) * Number(item.quantity);
    });

    html += `</tbody></table>`;
    cartPreview.innerHTML = html;
    document.getElementById('payBtn').disabled = false;
    updateTotalDisplay();
}

// keep text safe
function escapeHtml(s){
  if(!s) return '';
  return s.replace(/[&<>"']/g, function(m){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]; });
}

// ---------- CALCULATION ----------
function computeTotals(){
    const region = regionEl.value;
    shippingFee = (region === 'west') ? 8 : 12;

    const voucher = voucherEl.value.trim().toUpperCase();
    // voucher logic: you can expand, current rules:
    // NEW20 => rm20, NEW10 => rm10, HALF5 => 5% of subtotal
    voucherDiscount = 0;
    if(voucher === 'NEW20') voucherDiscount = 20;
    else if(voucher === 'NEW10') voucherDiscount = 10;
    else if(voucher === 'HALF5') voucherDiscount = baseTotal * 0.05;

    // do not let discount exceed subtotal + shipping (but usually should not)
    const maxDiscount = baseTotal + shippingFee;
    if(voucherDiscount > maxDiscount) voucherDiscount = maxDiscount;

    finalTotal = baseTotal + shippingFee - voucherDiscount;
    if(finalTotal < 0) finalTotal = 0;
}

function updateTotalDisplay(){
    computeTotals();
    summaryTotal.innerText = `Total: RM${finalTotal.toFixed(2)}`;
    let noteHtml = `Shipping fee: RM${shippingFee.toFixed(2)}<br>Voucher applied: -RM${voucherDiscount.toFixed(2)}`;
    summaryNote.innerHTML = noteHtml;
}

// ---------- EVENTS ----------
regionEl.addEventListener('change', updateTotalDisplay);

function onVoucherInput(){
    // small debounce not necessary, but we update live
    updateTotalDisplay();
}

// ---------- SUBMIT ----------
document.getElementById("payBtn").addEventListener("click", async () => {
    const name = document.getElementById('name').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const address = document.getElementById('address').value.trim();
    const region = regionEl.value;
    const payment = document.getElementById('payment').value;
    const voucher = voucherEl.value.trim().toUpperCase();

    if(!name || !phone || !address){
        document.getElementById("message").innerText = "Please fill in name, phone & address.";
        return;
    }
    if(!cart.length){
        document.getElementById("message").innerText = "Your cart is empty.";
        return;
    }

    // ensure totals up-to-date
    computeTotals();

    const payload = {
        name: name,
        phone: phone,
        address: address,
        region: region,
        shipping_fee: parseFloat(shippingFee.toFixed(2)),
        subtotal: parseFloat(baseTotal.toFixed(2)),
        discount: parseFloat(voucherDiscount.toFixed(2)),
        final_total: parseFloat(finalTotal.toFixed(2)),
        payment: payment,
        voucher: voucher,
        cart: cart
    };

    document.getElementById("payBtn").disabled = true;
    document.getElementById("message").innerText = "Processing order...";

    try {
        const res = await fetch("save_order.php", {
            method: "POST",
            headers: {"Content-Type":"application/json"},
            body: JSON.stringify(payload)
        });
        const json = await res.json();
        if(json.success){
            // clear cart and redirect to orders
            localStorage.removeItem('bloome_cart');
            window.location.href = "view_orders.php";
        } else {
            document.getElementById("message").innerText = json.error || "Order failed.";
            document.getElementById("payBtn").disabled = false;
        }
    } catch(err){
        document.getElementById("message").innerText = "Network/server error.";
        document.getElementById("payBtn").disabled = false;
    }
});

// init
renderCart();
updateTotalDisplay();
</script>

</body>
</html>
