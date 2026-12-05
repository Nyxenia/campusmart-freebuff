document.addEventListener("DOMContentLoaded", function () {
    const reportButton = document.getElementById("reportListingBtn");
    const reportDialog = document.getElementById("safetyReportDialog");
    const reportForm = document.getElementById("safetyReportForm");

    if (!reportButton || !reportDialog || !reportForm) {
        return;
    }

    const reportError = document.getElementById("safetyReportError");
    const reportProduct = document.getElementById("safetyReportProduct");
    const submitButton = document.getElementById("submitSafetyReport");
    const statusMessage = document.getElementById("detailMessage") ||
        document.getElementById("pageMessage");

    reportButton.addEventListener("click", function () {
        reportProduct.textContent = reportButton.dataset.productName || "";
        reportError.hidden = true;
        reportDialog.showModal();
    });

    document.getElementById("closeSafetyReport")
        .addEventListener("click", function () {
            reportDialog.close();
        });
    document.getElementById("cancelSafetyReport")
        .addEventListener("click", function () {
            reportDialog.close();
        });
    reportDialog.addEventListener("click", function (event) {
        if (event.target === reportDialog) {
            reportDialog.close();
        }
    });

    reportForm.addEventListener("submit", async function (event) {
        event.preventDefault();
        if (!reportForm.reportValidity()) {
            return;
        }

        const productId = Number(reportButton.dataset.productId);
        if (!Number.isSafeInteger(productId) || productId <= 0) {
            reportError.textContent =
                "The listing could not be identified. Close this form and try again.";
            reportError.hidden = false;
            return;
        }

        submitButton.disabled = true;
        reportError.hidden = true;
        try {
            const values = new FormData(reportForm);
            const response = await fetch(
                "../../php/api/safety_reports.php?action=submit",
                {
                    method: "POST",
                    credentials: "same-origin",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({
                        productId: productId,
                        reason: String(values.get("reason")),
                        details: String(values.get("details")).trim()
                    })
                }
            );
            const result = await response.json();
            if (!response.ok) {
                throw new Error(
                    result.error || "The report could not be submitted."
                );
            }

            reportForm.reset();
            reportDialog.close();
            if (statusMessage) {
                statusMessage.textContent =
                    "Your report was submitted for admin review.";
                statusMessage.hidden = false;
            }
        } catch (error) {
            reportError.textContent = error instanceof Error
                ? error.message
                : "The report could not be submitted.";
            reportError.hidden = false;
        } finally {
            submitButton.disabled = false;
        }
    });
});
