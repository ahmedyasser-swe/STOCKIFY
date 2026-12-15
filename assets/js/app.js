// assets/js/app.js
// The only JavaScript file in the project. Everything here runs in the browser only:
// no fetch, no JSON, no server calls. The PHP pages still do all the work.
// Follows the JavaScript notes: functions, conditions, loops, the DOM and events.

// 1) The menu button shows and hides the sidebar on small screens.
var menuToggle = document.getElementById("menuToggle");
var sidebar = document.getElementById("sidebar");

if (menuToggle != null && sidebar != null) {
    menuToggle.addEventListener("click", function () {
        sidebar.classList.toggle("open");
    });
}

// 2) In the product form, show quantity x unit price while the user types.
var quantityBox = document.getElementById("quantity");
var priceBox = document.getElementById("unit_price");
var totalBox = document.getElementById("liveTotal");

if (quantityBox != null && priceBox != null && totalBox != null) {
    function showTotal() {
        if (quantityBox.value == "" || priceBox.value == "") {
            totalBox.textContent = "";
            return;
        }
        var quantity = Number(quantityBox.value);
        var price = Number(priceBox.value);
        totalBox.textContent = "Total value: " + (quantity * price).toFixed(2) + " EGP";
    }

    quantityBox.addEventListener("input", showTotal);
    priceBox.addEventListener("input", showTotal);
    showTotal();
}

// 3) Ask before deleting. Every delete link carries the record name in data-name.
var deleteLinks = document.querySelectorAll(".delete-link");

for (var i = 0; i < deleteLinks.length; i++) {
    deleteLinks[i].addEventListener("click", function (event) {
        var name = this.getAttribute("data-name");
        var answer = confirm('Delete "' + name + '"?');
        if (!answer) {
            event.preventDefault();
        }
    });
}

// 4) In the stock form, show how many units the chosen product has right now.
var productSelect = document.getElementById("product_id");
var availableBox = document.getElementById("available");

if (productSelect != null && availableBox != null) {
    productSelect.addEventListener("change", function () {
        var option = productSelect.options[productSelect.selectedIndex];
        var quantity = option.getAttribute("data-quantity");
        if (quantity == null) {
            availableBox.textContent = "";
        } else {
            availableBox.textContent = "Available now: " + quantity;
        }
    });
}
