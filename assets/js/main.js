document.addEventListener("DOMContentLoaded", () => {
  const toggle = document.querySelector(".nav-toggle");
  const nav = document.querySelector(".nav");
  if (toggle && nav) toggle.addEventListener("click", () => nav.classList.toggle("open"));

  document.querySelectorAll("[data-filter-group]").forEach((group) => {
    const buttons = group.querySelectorAll("[data-filter]");
    const items = document.querySelectorAll(`#${group.dataset.filterGroup} [data-category]`);
    buttons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const val = btn.dataset.filter;
        buttons.forEach((b) => b.classList.toggle("active", b === btn));
        items.forEach((el) => {
          el.style.display = val === "all" || el.dataset.category === val ? "" : "none";
        });
      });
    });
  });

  const detailBox = document.getElementById("specialty-detail");
  document.querySelectorAll("[data-detail]").forEach((btn) => {
    btn.addEventListener("click", () => {
      if (!detailBox) return;
      detailBox.querySelector("h2").textContent = `Thông tin chi tiết: ${btn.dataset.title}`;
      detailBox.querySelector("p").textContent = btn.dataset.detail;
      detailBox.scrollIntoView({ behavior: "smooth", block: "nearest" });
    });
  });

  const preset = new URLSearchParams(location.search).get("chuyen-khoa");
  const selectEl = document.getElementById("specialty-select");
  if (preset && selectEl) selectEl.value = preset;

  const form = document.getElementById("booking-form");
  const status = document.getElementById("booking-status");
  if (form && status) {
    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      const btn = form.querySelector('button[type="submit"]');
      const payload = Object.fromEntries(new FormData(form).entries());
      if (btn) btn.disabled = true;
      status.textContent = "Đang gửi lịch khám...";
      try {
        const res = await fetch("api/book.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (!res.ok || !data.ok) throw new Error(data.message || "Đặt lịch thất bại.");
        status.textContent = `${data.message} Mã lịch #${data.id}.`;
        form.reset();
      } catch (err) {
        status.textContent = err.message || "Lỗi kết nối máy chủ.";
      } finally {
        if (btn) btn.disabled = false;
      }
    });
  }
});