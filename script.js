// Universal Order Form Handler
document.addEventListener("DOMContentLoaded", () => {
  const orderForm = document.getElementById("orderForm");

  if (orderForm) {
    orderForm.addEventListener("submit", function (e) {
      e.preventDefault();

      const itemName = document.getElementById("itemName").value;
      const itemPrice = parseFloat(document.getElementById("itemPrice").value);

      const name = document.getElementById("name").value.trim();
      const quantity = parseInt(document.getElementById("quantity").value);
      const phone = document.getElementById("phone").value.trim();

      if (!name || !quantity || !phone) {
        alert("⚠ Please fill out all fields before confirming your order.");
        return;
      }

      const total = itemPrice * quantity;

      alert(
        `🎉 Order Confirmed!\n\n` +
        `Customer: ${name}\n` +
        `Phone: ${phone}\n` +
        `Item: ${itemName}\n` +
        `Quantity: ${quantity}\n` +
        `Total: ₹${total}\n\n` +
        `Thank you for choosing Latte Love! ☕`
      );

      // redirect after confirmation
      window.location.href = "index.html"; 
    });
  }
});
// Contact Form Handling
document.addEventListener("DOMContentLoaded", function () {
  const contactForm = document.getElementById("contactForm");

  if (contactForm) {
    contactForm.addEventListener("submit", function (event) {
      event.preventDefault();

      const name = document.getElementById("contactName").value;
      const email = document.getElementById("contactEmail").value;
      const message = document.getElementById("contactMessage").value;

      if (name && email && message) {
        alert("✅ Thank you, " + name + "! Your message has been sent.\nWe will get back to you soon.");
        contactForm.reset();
      } else {
        alert("⚠ Please fill out all fields before submitting.");
      }
    });
  }
});
// Handle Reviews
document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("reviewForm");
  const reviewsContainer = document.getElementById("reviewsContainer");

  form.addEventListener("submit", (e) => {
    e.preventDefault();

    const name = document.getElementById("name").value;
    const reviewText = document.getElementById("reviewText").value;
    const rating = document.getElementById("rating").value;

    const li = document.createElement("li");
    li.innerHTML = `<strong>${name}</strong> (${rating}⭐): <br> ${reviewText}`;
    reviewsContainer.appendChild(li);

    form.reset();
    alert("✅ Thank you for your feedback!");
  });
});

