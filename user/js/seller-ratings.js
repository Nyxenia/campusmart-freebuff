(function () {
    "use strict";

    const STORAGE_KEY = "campusMart.sellerRatings";

    function readRatings() {
        let serialized;
        try {
            serialized = localStorage.getItem(STORAGE_KEY);
        } catch {
            return {};
        }
        if (serialized === null) return {};
        try {
            return JSON.parse(serialized);
        } catch {
            return {};
        }
    }

    function writeRatings(ratings) {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(ratings));
        } catch {
            // Ignore storage quota errors.
        }
    }

    function renderStars(value) {
        const rating = Number(value);
        if (!Number.isFinite(rating)) return "☆☆☆☆☆";

        const clampedRating = Math.max(0, Math.min(5, rating));
        const fullStars = Math.floor(clampedRating);
        const hasHalfStar = clampedRating % 1 !== 0;
        let stars = "";
        for (let i = 1; i <= 5; i++) {
            if (i <= fullStars) {
                stars += "★";
            } else if (hasHalfStar && i === fullStars + 1) {
                stars += "½";
            } else {
                stars += "☆";
            }
        }
        return stars;
    }

    function getSellerRating(sellerUsername) {
        const ratings = readRatings();
        const data = ratings[sellerUsername];
        if (!data) return null;

        const ratingList = data.ratings || [];
        const average =
            ratingList.length > 0
                ? (ratingList.reduce(function (a, b) { return a + b; }, 0) / ratingList.length).toFixed(1)
                : "New";

        return {
            average: average,
            count: ratingList.length,
            trades: data.tradeCount || 0,
            reviews: data.reviews || []
        };
    }

    function addRating(sellerUsername, rating, comment, reviewerUsername) {
        const ratings = readRatings();
        if (!ratings[sellerUsername]) {
            ratings[sellerUsername] = { ratings: [], reviews: [], tradeCount: 0 };
        }
        ratings[sellerUsername].ratings.push(Number(rating));
        ratings[sellerUsername].reviews.push({
            user: reviewerUsername,
            rating: Number(rating),
            comment: String(comment || "").trim(),
            date: new Date().toISOString()
        });
        writeRatings(ratings);
    }

    function incrementTradeCount(sellerUsername) {
        const ratings = readRatings();
        if (!ratings[sellerUsername]) {
            ratings[sellerUsername] = { ratings: [], reviews: [], tradeCount: 0 };
        }
        ratings[sellerUsername].tradeCount = (ratings[sellerUsername].tradeCount || 0) + 1;
        writeRatings(ratings);
    }

    function userHasRated(sellerUsername, reviewerUsername) {
        const data = getSellerRating(sellerUsername);
        if (!data) return false;
        return data.reviews.some(function (review) {
            return review.user === reviewerUsername;
        });
    }

    window.CampusMartSellerRatings = {
        renderStars,
        getSellerRating,
        addRating,
        incrementTradeCount,
        userHasRated
    };
})();