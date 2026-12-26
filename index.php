
<?php
$storeName = "متجري الإلكتروني";
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>متجري الإلكتروني</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #f4f6f9;
}

header {
    background: #14213d;
    color: white;
    padding: 25px;
    text-align: center;
}

nav {
    background: #571d21;
    padding: 15px;
    text-align: center;
}

nav a {
    color: white;
    text-decoration: none;
    margin: 15px;
}

.welcome {
    text-align: center;
    padding: 40px;
}

.products {
    display: flex;
    justify-content: center;
    gap: 20px;
    padding: 20px;
    flex-wrap: wrap;
}

.product {
    background: white;
    padding: 20px;
    width: 220px;
    text-align: center;
    border-radius: 12px;
    transition: 0.3s;
}

.product:hover {
    transform: translateY(-5px);
}

.product img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 10px;
}

button {
    background: #eb258f;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    cursor: pointer;
}

.cart-section {
    padding: 25px;
    text-align: center;
}

footer {
    background: #3c0303;
    color: white;
    text-align: center;
    padding: 20px;
}
</style>
</head>

<body>

<header>
    <h1><?php echo $storeName; ?></h1>
    <p>أفضل المنتجات تجدها هنا</p>
</header>

<nav>
    <a href="#">الرئيسية</a>
    <a href="#products">المنتجات</a>
    <a href="#cart">سلة المشتريات</a>
</nav>

<div class="welcome">
    <h2>أهلاً وسهلاً بكم</h2>
    <p>اكتشف منتجاتنا وتسوق بسهولة</p>
</div>

<h2 style="text-align:center" id="products">منتجاتنا</h2>

<div class="products">

    <div class="product">
        <img src="images/phone.jpg" alt="هاتف">
        <h3>هاتف</h3>
        <p>السعر: 2000 دينار</p>
        <button onclick="addToCart('هاتف', 2000)">
            أضف إلى السلة
        </button>
    </div>
 <div class="product">
        <img src="images/phone.jpg" alt="هاتف">
        <h3>هاتف</h3>
        <p>السعر: 2000 دينار</p>
        <button onclick="addToCart('هاتف', 2000)">
            أضف إلى السلة
        </button>
    </div>
    <div class="product">
        <img src="images/watch.jpg" alt="ساعة">
        <h3>ساعة</h3>
        <p>السعر: 1500 دينار</p>
        <button onclick="addToCart('ساعة', 1500)">
            أضف إلى السلة
        </button>
    </div>

</div>

<div class="cart-section" id="cart">

    <h2>سلة المشتريات 🛒</h2>

    <p>عدد المنتجات: <span id="count">0</span></p>

    <ul id="cartList"></ul>

    <h3>المجموع: <span id="total">0</span> دينار</h3>

</div>

<script>
let cart = JSON.parse(localStorage.getItem("cart")) || [];

function saveCart() {
    localStorage.setItem("cart", JSON.stringify(cart));
}

function updateCart() {

    let count = 0;
    let total = 0;

    let cartList = document.getElementById("cartList");

    cartList.innerHTML = "";

    cart.forEach(function(product, index) {

        count++;
        total += product.price;

        let item = document.createElement("li");

        item.innerText = product.name + " - " + product.price + " دينار ";

        let deleteButton = document.createElement("button");

        deleteButton.innerText = "حذف";

        deleteButton.onclick = function() {
            cart.splice(index, 1);
            saveCart();
            updateCart();
        };

        item.appendChild(deleteButton);
        cartList.appendChild(item);

    });

    document.getElementById("count").innerText = count;
    document.getElementById("total").innerText = total;
}

function addToCart(name, price) {

    cart.push({
        name: name,
        price: price
    });

    saveCart();
    updateCart();
}

updateCart();
    count++;
    total += price;

    document.getElementById("count").innerText = count;
    document.getElementById("total").innerText = total;

    let item = document.createElement("li");

    item.innerText = name + " - " + price + " دينار ";

    let deleteButton = document.createElement("button");

    deleteButton.innerText = "حذف";

    deleteButton.onclick = function() {
        item.remove();
        count--;
        total -= price;

        document.getElementById("count").innerText = count;
        document.getElementById("total").innerText = total;
    };

    item.appendChild(deleteButton);

    document.getElementById("cartList").appendChild(item);
}
</script>

<footer>
    جميع الحقوق محفوظة 2026
</footer>

</body>
</html>
