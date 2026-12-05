const fallbackProducts = {
    "casio-fx-991ex": {
        name: "Casio FX-991EX Scientific Calculator",
        category: "Electronics",
        tag: "MATH101 / CETA",
        condition: "Unopened",
        price: 800,
        priceNote: "Fixed Price",
        image: "../../images/image 7.png",
        imageAlt: "Casio FX-991EX scientific calculator",
        description: [
            "Unopened and ready for class",
            "Scientific calculator for coursework",
            "Meetup at UV Quad or CETA Building"
        ],
        seller: "@Alex_CCS (BSIT 3rd Year)",
        sellerUsername: "alex_ccs",
        rating: "4.9",
        trades: "12"
    },
    "uv-pe-shirt-l": {
        name: "UV PE Shirt (Size L)",
        category: "PE & Uniforms",
        tag: "CETA",
        condition: "Light wear",
        price: 200,
        priceNote: "Fixed Price",
        image: "../../images/image-removebg-preview 1.png",
        imageAlt: "University PE shirt",
        description: [
            "Size L university PE shirt",
            "Lightly used and in good condition",
            "Meetup at UV Quad or CETA Building"
        ],
        seller: "@CampusSeller_CETA",
        sellerUsername: "campusseller_ceta",
        rating: "4.8",
        trades: "8"
    },
    "organic-chemistry-textbook": {
        name: "Organic Chemistry Textbook",
        category: "Textbooks",
        tag: "CHEM101 / CAS",
        condition: "Used, with highlights",
        price: 350,
        priceNote: "Fixed Price",
        image: "",
        imageAlt: "Organic chemistry textbook",
        description: [
            "Useful for introductory organic chemistry",
            "Some highlighting and notes",
            "Meetup at UV Quad or CAS Building"
        ],
        seller: "@CampusSeller_CAS",
        sellerUsername: "campusseller_cas",
        rating: "4.9",
        trades: "6"
    },
    "ipad-air-64gb": {
        name: "iPad Air (64GB)",
        category: "Electronics",
        tag: "CETA",
        condition: "Like new",
        price: 12500,
        priceNote: "Fixed Price",
        image: "",
        imageAlt: "iPad Air tablet",
        description: [
            "64GB storage",
            "Like-new condition",
            "Meetup at UV Quad or CETA Building"
        ],
        seller: "@CampusSeller_CETA",
        sellerUsername: "campusseller_ceta",
        rating: "5.0",
        trades: "10"
    },
    "nursing-scrubs-m": {
        name: "Nursing Scrubs (M)",
        category: "Medical Uniforms",
        tag: "CAHS",
        condition: "Sealed set",
        price: 500,
        priceNote: "Fixed Price",
        image: "",
        imageAlt: "Nursing scrubs",
        description: [
            "Medium nursing scrub set",
            "Sealed and unused",
            "Meetup at UV Quad or CAHS Building"
        ],
        seller: "@CampusSeller_CAHS",
        sellerUsername: "campusseller_cahs",
        rating: "4.9",
        trades: "9"
    },
    "drafting-board": {
        name: "Drafting Board",
        category: "Stationery",
        tag: "CETA",
        condition: "Minor marks",
        price: 450,
        priceNote: "Fixed Price",
        image: "",
        imageAlt: "Drafting board",
        description: [
            "Drawing and drafting board",
            "Minor surface marks; fully usable",
            "Meetup at UV Quad or CETA Building"
        ],
        seller: "@CampusSeller_CETA",
        sellerUsername: "campusseller_ceta",
        rating: "4.8",
        trades: "7"
    }
};

window.CampusMartProducts = fallbackProducts;

function renderDatabaseProducts(products) {
    const grid = document.getElementById("productGrid");
    if (!grid) {
        return;
    }

    const cards = products.map(function (product) {
        const card = document.createElement("article");
        card.className = "product-card";
        card.tabIndex = 0;
        card.setAttribute("aria-label", "View details for " + product.name);
        card.dataset.productId = product.id;
        card.dataset.name = product.name;
        card.dataset.category = product.category;
        card.dataset.department = "";
        card.dataset.price = String(product.price);

        const imageFrame = document.createElement("div");
        imageFrame.className = "product-image";
        if (product.image) {
            const image = document.createElement("img");
            image.src = product.image;
            image.alt = product.imageAlt;
            imageFrame.appendChild(image);
        } else {
            const icon = document.createElement("i");
            icon.className = "fa-regular fa-image";
            icon.setAttribute("role", "img");
            icon.setAttribute("aria-label", "No photo available");
            imageFrame.appendChild(icon);
        }

        const heading = document.createElement("h3");
        heading.textContent = product.name;
        const location = document.createElement("p");
        location.className = "product-location";
        location.textContent = [product.condition, product.tag || product.category]
            .filter(Boolean)
            .join(" · ");

        const bottom = document.createElement("div");
        bottom.className = "product-bottom";
        const price = document.createElement("span");
        price.className = "price";
        price.textContent = Number(product.price).toLocaleString("en-PH", {
            style: "currency",
            currency: "PHP",
            minimumFractionDigits: 2
        });
        const addButton = document.createElement("button");
        addButton.className = "add-button";
        addButton.type = "button";
        addButton.setAttribute("aria-label", "View " + product.name);
        addButton.innerHTML = '<i class="fa-solid fa-plus" aria-hidden="true"></i>';
        bottom.append(price, addButton);

        const favoriteButton = document.createElement("button");
        favoriteButton.className = "favorite-button";
        favoriteButton.type = "button";
        favoriteButton.setAttribute("aria-label", "Add " + product.name + " to favorites");
        favoriteButton.innerHTML = '<i class="fa-regular fa-heart" aria-hidden="true"></i>';

        card.append(imageFrame, heading, location, bottom, favoriteButton);
        return card;
    });

    grid.replaceChildren(...cards);
}

function fetchAndRenderProducts() {
    return fetch("../../php/api/products.php", {
        credentials: "same-origin",
        headers: { Accept: "application/json" }
    })
        .then(async function (response) {
            const payload = await response.json();
            if (!response.ok) {
                throw new Error(payload.error || "Products could not be loaded.");
            }
            return payload.products;
        })
        .then(function (rows) {
            const products = {};
            rows.forEach(function (row) {
                const images = [
                    row.image || "",
                    row.image_2 || "",
                    row.image_3 || ""
                ];
                products[String(row.id)] = {
                    id: String(row.id),
                    name: row.name,
                    category: row.category,
                    tag: row.tag || "",
                    condition: row.condition || "",
                    price: Number(row.price),
                    priceNote: row.priceNote || "Fixed Price",
                    image: images.find(Boolean) || "",
                    images,
                    imageAlt: row.imageAlt || row.name,
                    description: Array.isArray(row.description) ? row.description : [],
                    seller: row.seller,
                    sellerUsername: row.sellerUsername,
                    rating: row.rating || "New",
                    trades: row.trades || "0",
                    department: ""
                };
            });
            window.CampusMartProducts = products;
            renderDatabaseProducts(Object.values(products));
            return products;
        })
        .catch(function (error) {
            console.error("CampusMart product database request failed:", error);
            const message = document.getElementById("pageMessage");
            if (message) {
                message.textContent = error instanceof Error
                    ? error.message + " Showing the sample listings for now."
                    : "The database could not be reached. Showing sample listings for now.";
                message.hidden = false;
            }
            return fallbackProducts;
        });
}

window.CampusMartProductsReady = fetchAndRenderProducts();

window.CampusMartRefreshProducts = fetchAndRenderProducts;
