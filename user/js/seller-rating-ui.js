document.addEventListener("DOMContentLoaded", function () {
    const rateButton = document.getElementById("rateSellerBtn");
    const ratingDialog = document.getElementById("sellerRatingDialog");
    const ratingForm = document.getElementById("sellerRatingForm");

    if (!rateButton || !ratingDialog || !ratingForm) {
        return;
    }

    const sellerRatings = window.CampusMartSellerRatings;
    const ratingSellerName = document.getElementById("ratingSellerName");
    const starRatingContainer = document.getElementById("starRating");
    const selectedRatingInput = document.getElementById("selectedRating");
    const ratingError = document.getElementById("sellerRatingError");
    const ratingDisplay = document.getElementById("sellerRating");
    const sellerTradesDisplay = document.getElementById("sellerTrades");
    const starsDisplay = document.querySelector(".seller-rating .rating-stars");
    const existingRatingHint = document.getElementById("existingRatingHint");
    const submitButton = document.getElementById("submitSellerRating");
    let selectedRating = 0;

    function updateStarUI() {
        starRatingContainer.querySelectorAll(".star-btn")
            .forEach(function (button) {
                const rating = Number(button.dataset.rating);
                const selected = rating <= selectedRating;
                button.classList.toggle("selected", selected);
                button.setAttribute("aria-checked", String(selected));
            });
        selectedRatingInput.value = String(selectedRating);
    }

    rateButton.addEventListener("click", function () {
        const sellerUsername = rateButton.dataset.sellerUsername || "";
        const currentUser = window.CampusMartAuth.getCurrentUser();
        if (!sellerRatings || !sellerUsername || !currentUser) {
            ratingError.textContent =
                "Seller ratings could not be loaded. Refresh the page and try again.";
            ratingError.hidden = false;
            ratingDialog.showModal();
            return;
        }

        const isSeller = currentUser.toLowerCase() ===
            sellerUsername.toLowerCase();
        if (isSeller || sellerRatings.userHasRated(sellerUsername, currentUser)) {
            rateButton.hidden = true;
            return;
        }

        ratingSellerName.textContent =
            rateButton.dataset.sellerName || sellerUsername;
        selectedRating = 0;
        updateStarUI();
        ratingError.hidden = true;
        existingRatingHint.hidden = true;
        ratingDialog.showModal();
    });

    starRatingContainer.querySelectorAll(".star-btn")
        .forEach(function (button) {
            button.addEventListener("click", function () {
                selectedRating = Number(button.dataset.rating);
                updateStarUI();
            });
        });

    document.getElementById("closeSellerRating")
        .addEventListener("click", function () {
            ratingDialog.close();
        });
    document.getElementById("cancelSellerRating")
        .addEventListener("click", function () {
            ratingDialog.close();
        });
    ratingDialog.addEventListener("click", function (event) {
        if (event.target === ratingDialog) {
            ratingDialog.close();
        }
    });

    ratingForm.addEventListener("submit", function (event) {
        event.preventDefault();
        if (!selectedRating || selectedRating < 1 || selectedRating > 5) {
            ratingError.textContent = "Please select a star rating.";
            ratingError.hidden = false;
            return;
        }

        const sellerUsername = rateButton.dataset.sellerUsername;
        const currentUser = window.CampusMartAuth.getCurrentUser();
        ratingError.hidden = true;
        submitButton.disabled = true;
        try {
            sellerRatings.addRating(
                sellerUsername,
                selectedRating,
                document.getElementById("sellerReviewComment").value,
                currentUser
            );
            const updatedRating =
                sellerRatings.getSellerRating(sellerUsername);
            if (!updatedRating || !updatedRating.reviews.some(function (review) {
                return review.user === currentUser;
            })) {
                throw new Error(
                    "Your rating could not be saved in this browser."
                );
            }
            const numericRating = Number(updatedRating.average);
            ratingDisplay.textContent = updatedRating.average;
            sellerTradesDisplay.textContent = updatedRating.trades;
            starsDisplay.textContent =
                sellerRatings.renderStars(numericRating);
            starsDisplay.setAttribute(
                "aria-label",
                numericRating + " out of 5 stars"
            );
            rateButton.hidden = true;
            ratingForm.reset();
            selectedRating = 0;
            updateStarUI();
            ratingDialog.close();
        } catch (error) {
            ratingError.textContent = error instanceof Error
                ? error.message
                : "Your rating could not be saved.";
            ratingError.hidden = false;
        } finally {
            submitButton.disabled = false;
        }
    });
});
