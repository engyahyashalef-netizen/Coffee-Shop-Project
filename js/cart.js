// cart.js
let cart  = JSON.parse(sessionStorage.getItem("cart")) || [];
let total = parseFloat(sessionStorage.getItem("total")) || 0;

// Add item to cart
function addToCart(item, price) {
  cart.push({ item, price });
  total += price;
  updateCart();
  sessionStorage.setItem("cart", JSON.stringify(cart));
  sessionStorage.setItem("total", total);
}

// Refresh cart display if on cart/order page
function updateCart() {
  const cartTable  = document.getElementById("cart-items");
  const totalPrice = document.getElementById("total-price");
  if (!cartTable || !totalPrice) return;

  cartTable.innerHTML = cart.map(({item,price}) =>
    `<tr><td>${item}</td><td>OMR ${price.toFixed(2)}</td></tr>`
  ).join('');
  totalPrice.textContent = `Total: OMR ${total.toFixed(2)}`;
}

// Proceed to order page
function proceedToOrder() {
  if (cart.length === 0) {
    alert("Your cart is empty! Add items before proceeding.");
    return;
  }
  sessionStorage.setItem("cart", JSON.stringify(cart));
  sessionStorage.setItem("total", total);
  window.location.href = "order.php";
}

// Show payment options
function showPaymentOptions() {
  const name    = document.getElementById("name").value.trim();
  const contact = document.getElementById("contact").value.trim();
  if (!name || !/^[0-9]{10}$/.test(contact)) {
    alert("Please enter a valid name and 10-digit phone number.");
    return;
  }
  document.getElementById("custName").textContent    = name;
  document.getElementById("custContact").textContent = contact;
  document.getElementById("orderTotal").textContent  = total.toFixed(2);
  document.getElementById("paymentSection").style.display = 'block';
}

// Confirm and submit order
function confirmOrder(paymentMethod) {
  const name    = document.getElementById("custName").textContent;
  const contact = document.getElementById("custContact").textContent;
  const products = cart.map(i => `${i.item} - OMR ${i.price.toFixed(2)}`);

  const payload = new FormData();
  payload.append("name", name);
  payload.append("contact", contact);
  payload.append("products", JSON.stringify(products));
  payload.append("total", total.toFixed(2));
  payload.append("payment_mode", paymentMethod);

  fetch("place_order.php", { method: "POST", body: payload })
    .then(res => res.text())
    .then(msg => {
      alert(msg);
      document.getElementById("orderMessage").textContent =
        paymentMethod === 'cash'
          ? "Order placed!"
          : "Payment successful and order placed!";
      sessionStorage.removeItem("cart");
      sessionStorage.removeItem("total");
    })
    .catch(console.error);
}

// Greeting and clock
function greet() {
  const hour = new Date().getHours();
  const text = hour < 12 ? 'صباح الخير!' : hour < 18 ? 'مساء الخير!' : 'مساء الخير متأخرًا!';
  document.getElementById('greeting').textContent = text;
}

function showTime() {
  document.getElementById('current-time').textContent = new Date().toLocaleString();
}

document.addEventListener('DOMContentLoaded', () => {
  updateCart();
  if (document.getElementById('greeting')) {
    greet();
    showTime();
    setInterval(showTime, 60000);
  }
});