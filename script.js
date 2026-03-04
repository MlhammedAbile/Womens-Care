// Toggle Awareness & FAQ
function toggleTopic(element) {
    let paragraph = element.querySelector("p");
    paragraph.classList.toggle("hidden");
}

// Period Tracker
function calculateNextPeriod() {
    let lastDate = new Date(document.getElementById("lastPeriod").value);
    let cycle = parseInt(document.getElementById("cycleLength").value);

    if (!lastDate || !cycle) {
        alert("Fill all fields");
        return;
    }

    let nextDate = new Date(lastDate);
    nextDate.setDate(lastDate.getDate() + cycle);

    let history = JSON.parse(localStorage.getItem("periodHistory")) || [];
    history.push(lastDate.toDateString());

    localStorage.setItem("periodHistory", JSON.stringify(history));

    document.getElementById("result").innerHTML = `
        Next Period: ${nextDate.toDateString()} <br>
        Cycle Length: ${cycle} days
    `;
}

// Doctor Booking
function bookDoctor(name) {
    let date = prompt("Select appointment date (YYYY-MM-DD)");
    if (!date) return;

    let appointments = JSON.parse(localStorage.getItem("appointments")) || [];
    appointments.push({ doctor: name, date: date });

    localStorage.setItem("appointments", JSON.stringify(appointments));
    renderAppointments();
}

function renderAppointments() {
    let container = document.getElementById("appointmentList");
    if (!container) return;

    container.innerHTML = "";

    let appointments = JSON.parse(localStorage.getItem("appointments")) || [];

    appointments.forEach((app, index) => {
        container.innerHTML += `
            <div class="appointment-item">
                ${app.doctor} - ${app.date}
                <button onclick="cancelAppointment(${index})">Cancel</button>
            </div>
        `;
    });
}

function cancelAppointment(index) {
    let appointments = JSON.parse(localStorage.getItem("appointments")) || [];
    appointments.splice(index, 1);
    localStorage.setItem("appointments", JSON.stringify(appointments));
    renderAppointments();
}

document.addEventListener("DOMContentLoaded", renderAppointments);
function displayAppointments() {
    let appointments = JSON.parse(localStorage.getItem("appointments")) || [];
    let list = document.getElementById("appointmentList");
    if (!list) return;

    list.innerHTML = "";

    appointments.forEach(app => {
        let li = document.createElement("li");
        li.textContent = app.doctor + " on " + app.date;
        list.appendChild(li);
    });
}

// Modal
function openModal(text) {
    document.getElementById("modal").style.display = "block";
    document.getElementById("modalText").innerText = text;
}

function closeModal() {
    document.getElementById("modal").style.display = "none";
}

// Contact Form
function validateForm() {
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let message = document.getElementById("message").value;

    if (name === "" || email === "" || message === "") {
        alert("Please fill all fields!");
        return false;
    }

    alert("Message Sent Successfully!");
    return true;
}
function generateTip() {
    const tips = [
        "Drink 2-3 litres of water daily 💧",
        "Regular exercise improves hormonal balance 🏃‍♀️",
        "Maintain proper sleep cycle 😴",
        "Consult doctor for irregular cycles 👩‍⚕️"
    ];

    let random = Math.floor(Math.random() * tips.length);
    document.getElementById("healthTip").innerText = tips[random];
}
function goBack() {
    window.history.back();
}
function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");
}

function closeMenu() {
    document.getElementById("navLinks").classList.remove("active");
}

// Load appointments if on doctors page
document.addEventListener("DOMContentLoaded", displayAppointments);