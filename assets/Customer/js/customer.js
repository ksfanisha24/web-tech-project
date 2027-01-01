function validateCheckoutForm(form) {
    let errors = [];
    if (form.receiver_name.value.trim() === "") errors.push("Receiver name is required.");
    if (form.phone.value.trim() === "") errors.push("Phone number is required.");
    if (form.shipping_address.value.trim() === "") errors.push("Shipping address is required.");
    return showFormErrors("js-form-error", errors);
}

function makeEl(tag, className, text) {
    let el = document.createElement(tag);
    if (className) el.className = className;
    if (text !== undefined) el.textContent = text;
    return el;
}

let searchInput = document.getElementById("ajax-search-input");
let categorySelect = document.getElementById("ajax-category-select");
let sizeSelect = document.getElementById("ajax-size-select");
let productGrid = document.getElementById("product-grid");

if (productGrid && (searchInput || categorySelect || sizeSelect)) {
    let endpoint = productGrid.getAttribute("data-ajax-url");
    let detailsUrl = productGrid.getAttribute("data-details-url");
    let timer;
    let reqNum = 0;

    let runSearch = function () {
        let q = searchInput ? searchInput.value.trim() : "";
        let cat = categorySelect ? categorySelect.value : "0";
        let size = sizeSelect ? sizeSelect.value : "";
        let current = ++reqNum;
        let url = endpoint + "?ajax=1&category=" + encodeURIComponent(cat) + "&size=" + encodeURIComponent(size) + "&q=" + encodeURIComponent(q);

        requestJSON(url, function (data) {
            if (current !== reqNum) return;
            productGrid.textContent = "";
            let items = data.products || [];
            if (items.length === 0) {
                productGrid.appendChild(makeEl("div", "empty-state", "No products found."));
                return;
            }
            for (let p of items) {
                let card = makeEl("div", "product-card");
                let top = makeEl("div");
                let imgBox = makeEl("div", "product-image-box");
                if (p.image_url) {
                    let img = makeEl("img"); img.src = p.image_url; img.alt = p.product_name;
                    imgBox.appendChild(img);
                } else {
                    imgBox.textContent = "No Image";
                }
                top.appendChild(imgBox);
                top.appendChild(makeEl("span", "tag-pink", p.category_name));
                top.appendChild(makeEl("h3", "", p.product_name));
                top.appendChild(makeEl("p", "text-muted", p.description || ""));

                let bottom = makeEl("div");
                bottom.appendChild(makeEl("div", "product-price", "Tk " + parseFloat(p.price).toFixed(2)));
                if (p.sizes_list) bottom.appendChild(makeEl("p", "text-muted", "Sizes: " + p.sizes_list));
                let stock = parseInt(p.total_stock, 10);
                let badgeWrap = makeEl("p");
                badgeWrap.appendChild(makeEl("span", stock > 0 ? "badge badge-active" : "badge badge-inactive", stock > 0 ? "In Stock (" + stock + ")" : "Out of Stock"));
                bottom.appendChild(badgeWrap);
                let link = makeEl("a", "btn btn-green", "View Details");
                link.href = detailsUrl + "?id=" + encodeURIComponent(p.product_id);
                bottom.appendChild(link);

                card.appendChild(top); card.appendChild(bottom);
                productGrid.appendChild(card);
            }
        }, function () {
            if (current !== reqNum) return;
            productGrid.textContent = "";
            productGrid.appendChild(makeEl("div", "empty-state", "Search failed."));
        });
    };

    if (searchInput) searchInput.addEventListener("input", function () { clearTimeout(timer); timer = setTimeout(runSearch, 250); });
    if (categorySelect) categorySelect.addEventListener("change", runSearch);
    if (sizeSelect) sizeSelect.addEventListener("change", runSearch);
}
