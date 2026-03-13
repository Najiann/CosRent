let rentals = window.rentalsData;
let costumeId = window.costumeId;

let currentYear = new Date().getFullYear();
let currentMonth = new Date().getMonth() + 1;

let startDate = null;
let endDate = null;

const title = document.getElementById("monthTitle");
const grid = document.getElementById("calendarGrid");
const bookBtn = document.getElementById("bookBtn");

bookBtn.style.display = "none";

// ===============================
// RENDER CALENDAR
// ===============================
function renderCalendar(year, month) {

    grid.innerHTML = "";

    let date = new Date(year, month - 1, 1);
    let daysInMonth = new Date(year, month, 0).getDate();

    title.innerText = date.toLocaleDateString("en-US", {
        year: "numeric",
        month: "long",
    });

    for (let d = 1; d <= daysInMonth; d++) {
        let fullDate = `${year}-${String(month).padStart(2, "0")}-${String(d).padStart(2, "0")}`;

        let div = document.createElement("div");
        div.className =
            "calendar-day aspect-square flex items-center justify-center rounded-xl text-sm font-bold cursor-pointer bg-indigo-50 text-indigo-600";
        div.dataset.date = fullDate;
        div.innerText = d;

        grid.appendChild(div);
    }

    markBookedDates();
    enableSelection();
}

// ===============================
// MARK RENTED & CLEANING DATES
// ===============================
function markBookedDates() {
    document.querySelectorAll(".calendar-day").forEach((day) => {
        let date = day.dataset.date;

        rentals.forEach((r) => {
            if (date >= r.tanggal_pinjam && date <= r.tanggal_ready) {

                // remove available class
                day.classList.remove("bg-indigo-50", "bg-indigo-200");

                if (date <= r.tanggal_kembali) {
                    day.classList.add("bg-red-500", "text-white", "cursor-not-allowed"); // rented
                } else {
                    day.classList.add("bg-orange-500", "text-white", "cursor-not-allowed"); // cleaning
                }
            }
        });
    });
}

// ===============================
// ENABLE SELECT DATE
// ===============================
function enableSelection() {
    document.querySelectorAll(".calendar-day").forEach((day) => {

        if (day.classList.contains("cursor-not-allowed")) return;

        day.addEventListener("click", function () {

            // ---- First Click (start date)
            if (!startDate) {
                startDate = this.dataset.date;

                this.classList.remove("bg-indigo-50", "bg-indigo-200");
                this.classList.add("bg-green-500", "text-white");

                return;
            }

            // ---- Second Click (end date)
            if (!endDate) {
                endDate = this.dataset.date;

                if (endDate < startDate) {
                    alert("Tanggal tidak valid!");
                    resetSelection();
                    return;
                }

                let ok = validateRange(startDate, endDate);

                if (!ok) {
                    resetSelection();
                    return;
                }

                bookBtn.style.display = "block";
                bookBtn.href = `/booking?costume=${costumeId}&start=${startDate}&end=${endDate}`;
                return;
            }

            // ---- Reset if 3rd click
            resetSelection();
        });
    });
}

// ===============================
// VALIDATE DATE RANGE
// ===============================
function validateRange(start, end) {
    let count = 0;
    let ok = true;

    document.querySelectorAll(".calendar-day").forEach((day) => {
        let dt = day.dataset.date;

        if (dt >= start && dt <= end) {

            if (day.classList.contains("bg-red-500") || day.classList.contains("bg-orange-500")) {
                alert("Tanggal bentrok dengan rental lain!");
                ok = false;
            } else {
                day.classList.remove("bg-indigo-50", "bg-indigo-200");
                day.classList.add("bg-green-500", "text-white");
                count++;
            }
        }
    });

    if (count < 3) {
        alert("Minimal rental 3 hari");
        return false;
    }

    return ok;
}

// ===============================
// RESET
// ===============================
function resetSelection() {
    startDate = null;
    endDate = null;
    bookBtn.style.display = "none";

    document.querySelectorAll(".calendar-day").forEach((day) => {
        if (
            !day.classList.contains("bg-red-500") &&
            !day.classList.contains("bg-orange-500")
        ) {
            day.classList.remove("bg-green-500", "text-white");

            // restore available color
            day.classList.add("bg-indigo-50", "text-indigo-600");
        }
    });
}

// ===============================
// NAVIGATION BUTTONS
// ===============================
document.getElementById("nextMonth").addEventListener("click", () => {
    currentMonth++;
    if (currentMonth > 12) {
        currentMonth = 1;
        currentYear++;
    }
    renderCalendar(currentYear, currentMonth);
});

document.getElementById("prevMonth").addEventListener("click", () => {
    currentMonth--;
    if (currentMonth < 1) {
        currentMonth = 12;
        currentYear--;
    }
    renderCalendar(currentYear, currentMonth);
});

renderCalendar(currentYear, currentMonth);