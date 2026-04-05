document.addEventListener("DOMContentLoaded", function () {
    
    // Pro-tip: Using an absolute path (/) ensures this works whether 
    // you are on the homepage (/) or a subpage (/about/)
    const templatePath = "/templates/";

    // Include Header
    fetch(templatePath + "header.html")
        .then((response) => {
            if (!response.ok) throw new Error("Network response was not ok");
            return response.text();
        })
        .then((data) => {
            document.querySelector("header").innerHTML = data;

            // Ensure `custom.js` runs only after the header is loaded
            const event = new Event("headerLoaded");
            document.dispatchEvent(event);
        })
        .catch((error) => console.error("Error loading header:", error));

    // Load Footer
    fetch(templatePath + "footer.html")
        .then((response) => {
            if (!response.ok) throw new Error("Network response was not ok");
            return response.text();
        })
        .then((data) => {
            document.querySelector("footer").innerHTML = data;
        })
        .catch((error) => console.error("Error loading footer:", error));

    // Load Declarations
    fetch(templatePath + "declarations.html")
        .then((response) => {
            if (!response.ok) throw new Error("Network response was not ok");
            return response.text();
        })
        .then((data) => {
            const declContainer = document.querySelector("#declarations-container");
            if (declContainer) {
                declContainer.innerHTML = data;
                initializeCSlick(); // Initialize Slick after loading declarations
            }
        })
        .catch((error) => console.error("Error loading declarations:", error));
});

// Function to set active class on navigation links
function setActiveClass() {
    const navLinks = document.querySelectorAll(".nav-link");
    const currentPage = window.location.pathname.split("/").pop() || "index.html"; // Fallback for root

    navLinks.forEach((link) => {
        // If the link matches the current page, add the 'active' class
        if (link.getAttribute("href") === currentPage || link.getAttribute("href") === "/" + currentPage) {
            link.classList.add("active");
        }
    });
}

// Function to make the header sticky
function makeHeaderSticky() {
    const header = document.getElementById("stickyHeader");
    if (!header) {
        console.error("Header element not found!");
        return;
    }

    const sticky = header.offsetTop;

    window.addEventListener("scroll", function () {
        if (window.pageYOffset > sticky) {
            header.classList.add("sticky");
        } else {
            header.classList.remove("sticky");
        }
    });
}

// Function to initialize Slick Slider AFTER declarations content is loaded
function initializeCSlick() {
    if ($(".c-slider").length > 0) {
        $(".c-slider").slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,
            dots: false,
            draggable: false,
            waitForAnimate: true,
            lazyLoad: "ondemand",
            fade: false,
            speed: 30000,
        });

        // Bind the click event for next-slide
        $(".next-slide").on("click", function () {
            var img_src = $(this).html();

            $(".next-slide.nav-active").removeClass("nav-active");
            $(this).addClass("nav-active");

            $(".slider-main-img").html(img_src);

            var slideno = $(this).data("slide");
            $(".c-slider").slick("slickGoTo", slideno - 1, true);
        });

        console.log("Slick initialized!");
    } else {
        console.log("c-slider not found!");
    }
}