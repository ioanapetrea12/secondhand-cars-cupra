document.addEventListener("DOMContentLoaded", () => {
    //console.log("main.js is running");

    const fuelFilter = document.getElementById("fuelFilter");
    const modelFilter = document.getElementById("modelFilter");
    const ageFilter = document.getElementById("ageFilter");
    const priceFilter = document.getElementById("priceFilter");
    const applyButton = document.getElementById("applyFilters");

    //const filter = document.getElementById("fuelFilter");
    //const carList = document.getElementById("carList");

    function loadCupras(fuel = "", model = "", age = "", price = "") {
        console.log("loadCupras called");

        const params = new URLSearchParams();
        if (fuel) params.append("fuel", fuel);
        if (model) params.append("model", model);
        if (age) params.append("age", age);
        if (price) params.append("price", price);

        document.getElementById("filterInfo").textContent =
            `Currently filtering by: ${fuel || "any fuel"}, ${model || "any model"}, max age: ${age || "any"}, max price: ${price || "any"}`;

        fetch(`api/get_cars.php?${params.toString()}`)
            .then(res => res.json())
            .then(data => {
                const carList = document.getElementById("carList");
                carList.innerHTML = "";

                if (data.length === 0) {
                    carList.innerHTML = "<p>No Cupras match your filters.</p>";
                    return;
                }

                data.forEach(cupra => {
                    const div = document.createElement("div");
                    div.classList.add("cupra-card");

                    div.innerHTML = `
                        <div class="card-content">
                            <img src="${getCupraImage(cupra.model, cupra.age)}" alt="${cupra.model}" class="cupra-img">

                            <div class="card-details">
                            <h3>${cupra.model}</h3>
                            <p><strong>Fuel:</strong> ${cupra.fuel}</p>
                            <p><strong>Power:</strong> ${cupra.engine_power} HP</p>
                            <p><strong>Price:</strong> €${cupra.price}</p>
                            <p><strong>Color:</strong> ${cupra.color}</p>
                            <p><strong>Age:</strong> ${cupra.age} years</p>
                            <p><strong>History:</strong> ${cupra.history}</p>

                            <div class="button-group">
                                <a href="edit_car.php?id=${cupra.id}" class="cupra-button edit-button">Edit</a>
                                <a href="delete_car.php?id=${cupra.id}" class="cupra-button delete-button"> Delete</a>
                            </div>
                            </div>
                        </div>
                    `;
                    carList.appendChild(div);
                });
            });
    }

    function getCupraImage(model, age) {
        model = model.toLowerCase();

        if (model.includes("formentor")) {
            if (age <= 1) return "https://ireland.apollo.olxcdn.com/v1/files/eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJmbiI6Imh4Y2trczQzcWQyeTItQVVUT1ZJVFJPIiwidyI6W3siZm4iOiJxN216NTNiaWZwemstQVVUT1ZJVFJPIiwicyI6IjE2IiwiYSI6IjAiLCJwIjoiMTAsLTEwIn1dfQ.WXYOISfFqjOXHBRuooXEj6-C5t46_6fbMnHzuoNetyA/image;s=1440x0;q=80";
            if (age <= 3) return "https://ireland.apollo.olxcdn.com/v1/files/eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJmbiI6Ijl5b2pmMzFxY3dvYzEtQVVUT1ZJVFJPIiwidyI6W3siZm4iOiJxN216NTNiaWZwemstQVVUT1ZJVFJPIiwicyI6IjE2IiwiYSI6IjAiLCJwIjoiMTAsLTEwIn1dfQ.M3IQnm6WwUUSZ3ywJIJi3ougkluJD7yQzEbz7U3gt8c/image;s=1440x0;q=100";
            return "https://vmscdn.porscheinformatik.com/s2/ro/077E630C09A7CFD1B5D74D59DAA1A8C8/images/cd5cd7ed-ff70-470d-bc60-3f92559c97e6/440";
        }

        if (model.includes("leon")) {
            return age <= 2
                ? "https://www.cupraofficial.com/content/dam/public/cupra-website/cars/leon/cc-lite/Q7Q7_49D.png"
                : "https://i.ytimg.com/vi/F1gIffQ0Qyc/hq720.jpg?sqp=-oaymwE7CK4FEIIDSFryq4qpAy0IARUAAAAAGAElAADIQj0AgKJD8AEB-AH-CYAC0AWKAgwIABABGDogUyhyMA8=&rs=AOn4CLAtFN0sXEH5CYz7jhhjTW-W90dV2w";
        }

        if (model.includes("born")) {
            return "https://images.netdirector.co.uk/gforces-auto/image/upload/q_auto,c_crop,f_auto,fl_lossy,x_616,y_146,w_2777,h_1853/w_804,h_536,c_fill/auto-client/31372184e5dd0a719c186248e62471f1/cupra_born_vz_side_view_in_dark_forest_.jpg";
        }

        if (model.includes("ateca")) {
            return age <= 2
                ? "https://bluesky.cdn.imgeng.in/cogstock-images/at-90115eacbb1347b68ad28e7e6791100d.jpg?imgeng=/w_480/"
                : "https://cdn.uk.prod.group-mobility-trader.com/images/cas/007835d29ee29cff023db03fe89ca4b4/3c78e4c2d0fc79b18b35bbde06e52ad2.jpg";
        }

        return "https://preview2.netcarshow.com/Cupra-Formentor-2025-Front_Three-Quarter.22bed3fb.jpg";
    }

    if (applyButton) {
    applyButton.addEventListener("click", () => {
        const fuel = fuelFilter.value;
        const model = modelFilter.value;
        const age = ageFilter.value;
        const price = priceFilter.value;

        console.log("Apply button clicked");
        loadCupras(fuel, model, age, price);
    });
    } else {
        console.warn("applyFilters button not found in DOM.");
    }

    loadCupras(); // Initial load
});
