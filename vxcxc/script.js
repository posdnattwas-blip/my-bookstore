document.addEventListener("DOMContentLoaded", () => {
  // --- Auth Guards & UI Initialization ---
  const user = getCurrentUser();
  const isAuthPage = window.location.pathname.includes("index.php") || window.location.pathname.endsWith("/");
  const isRegisterPage = window.location.pathname.includes("register.php");

  if (!user && !isAuthPage && !isRegisterPage) {
    window.location.href = "index.php";
    return;
  }

  if (user && isAuthPage) {
    window.location.href = "dashboard.php";
    return;
  }

  // --- Global Variables ---
  const logoutBtn = document.querySelector(".logout");
  const catalogGrid = document.querySelector("#bookGrid"); // Unified ID
  let allBooks = [];
  let cart = [];

  // Update Profile UI
  if (user) {
    const userNameEl = document.querySelector(".user-name");
    const userRoleEl = document.querySelector(".user-role");
    const adminLink = document.querySelector('[href="admin.php"]');

    if (userNameEl) userNameEl.innerText = user.fullname;
    if (userRoleEl) userRoleEl.innerText = user.role.charAt(0).toUpperCase() + user.role.slice(1);

    // Hide admin link if not admin
    if (adminLink && user.role !== 'admin') {
      adminLink.style.display = 'none';
    }
  }

  // Handle Logout
  if (logoutBtn) {
    logoutBtn.addEventListener("click", (e) => {
      e.preventDefault();
      logout();
    });
  }

  // --- View Management ---
  const navItems = document.querySelectorAll(".nav-item");
  const viewSections = document.querySelectorAll(".view-section");

  navItems.forEach(item => {
    item.addEventListener("click", (e) => {
      const view = item.getAttribute("data-view");
      if (!view) return;
      e.preventDefault();

      navItems.forEach(ni => ni.classList.remove("active"));
      item.classList.add("active");

      viewSections.forEach(vs => vs.classList.remove("active"));
      const targetView = document.getElementById(`${view}View`);
      if (targetView) targetView.classList.add("active");

      if (view === "my-books") {
        renderMyBooks();
      }
    });
  });

  // --- Settings Logic ---
  window.setAccent = (color) => {
    document.documentElement.style.setProperty('--primary', color);
    document.documentElement.style.setProperty('--primary-hover', color); // Simplified hover

    // Update active state of buttons
    document.querySelectorAll('.color-btn').forEach(btn => {
      btn.style.border = 'none';
      btn.style.opacity = '0.7';
    });
    event.currentTarget.style.border = '2px solid #fff';
    event.currentTarget.style.opacity = '1';
  };

  // --- Catalog Rendering ---
  /* Cart Logic */
  const cartDrawer = document.getElementById('cartDrawer');
  const cartOverlay = document.getElementById('cartOverlay');
  const cartCountBadge = document.getElementById('cartCount');
  const cartItemsContainer = document.getElementById('cartItems');
  const cartTotalItems = document.getElementById('cartTotalItems');

  window.toggleCart = () => {
    cartDrawer.classList.toggle('active');
    cartOverlay.classList.toggle('active');
    renderCart();
  };

  window.addToCart = (bookId) => {
    const book = allBooks.find(b => b.id == bookId);
    if (!book) return;

    if (cart.find(item => item.id == book.id)) {
      alert("This book is already in your cart.");
      return;
    }

    cart.push(book);
    updateCartBadge();
    // alert(`${book.title} added to cart!`);

    // Animate badge
    const badge = document.querySelector('.cart-icon-wrapper');
    if (badge) {
      badge.style.transform = "scale(1.2)";
      setTimeout(() => badge.style.transform = "scale(1)", 200);
    }
  };

  window.removeFromCart = (bookId) => {
    cart = cart.filter(item => item.id != bookId);
    updateCartBadge();
    renderCart();
  };

  const updateCartBadge = () => {
    if (cartCountBadge) {
      cartCountBadge.innerText = cart.length;
      if (cart.length > 0) {
        cartCountBadge.style.display = "flex";
      } else {
        cartCountBadge.style.display = "none";
      }
    }
  };

  const renderCart = () => {
    if (!cartItemsContainer) return;
    cartTotalItems.innerText = cart.length;
    cartItemsContainer.innerHTML = "";

    if (cart.length === 0) {
      cartItemsContainer.innerHTML = '<div class="empty-cart-msg">Your cart is empty</div>';
      return;
    }

    cart.forEach(book => {
      const item = document.createElement('div');
      item.className = 'cart-item animate-fade-in';

      let imgHtml = '';
      if (book.image && book.image.startsWith('http')) {
        imgHtml = `<img src="${book.image}" class="cart-item-img" alt="${book.title}">`;
      } else {
        imgHtml = `<div class="cart-item-img" style="display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#888"><i class="fas ${book.icon}"></i></div>`;
      }

      item.innerHTML = `
                  ${imgHtml}
                  <div class="cart-item-info">
                      <h4>${book.title}</h4>
                      <p>${book.author}</p>
                  </div>
                  <button class="remove-item-btn" onclick="removeFromCart(${book.id})">
                      <i class="fas fa-trash"></i>
                  </button>
              `;
      cartItemsContainer.appendChild(item);
    });
  };

  window.checkout = async () => {
    if (cart.length === 0) {
      alert("Your cart is empty!");
      return;
    }

    const user = getCurrentUser();
    if (!user) {
      alert("Please login first.");
      window.location.href = 'index.php';
      return;
    }

    const duration = document.getElementById('borrowDuration').value;
    const bookIds = cart.map(b => b.id);
    const btn = document.querySelector('.checkout-btn');

    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    btn.disabled = true;

    try {
      const res = await fetch('api/batch_borrow.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          user_id: user.id,
          books: bookIds,
          days: duration
        })
      });
      const result = await res.json();

      if (result.success) {
        alert("🎉 Borrow Successful! Returns expected in " + duration + " days.");
        cart = [];
        updateCartBadge();
        toggleCart();
        renderBooks(); // Update stock status
      } else {
        alert("Checkout Failed: " + result.message);
      }
    } catch (error) {
      console.error(error);
      alert("An error occurred during checkout.");
    } finally {
      btn.innerHTML = originalText;
      btn.disabled = false;
    }
  };

  // --- Currency & Formatting Helper ---
  const currencyMap = {
    'en': { symbol: '$', rate: 1 },
    'th': { symbol: '฿', rate: 35 },
    'zh-CN': { symbol: '¥', rate: 7.2 },
    'ja': { symbol: '¥', rate: 150 },
    'ko': { symbol: '₩', rate: 1300 },
    'fr': { symbol: '€', rate: 0.92 },
    'de': { symbol: '€', rate: 0.92 },
    'ru': { symbol: '₽', rate: 90 }
  };

  const formatPrice = (price) => {
    const lang = localStorage.getItem('selected_lang') || 'en';
    const config = currencyMap[lang] || currencyMap['en'];
    const converted = (price * config.rate).toLocaleString(undefined, {
      minimumFractionDigits: 0,
      maximumFractionDigits: 2
    });
    return `${config.symbol}${converted}`;
  };

  // Listen for language changes to refresh prices
  window.addEventListener('languageChanged', () => {
    if (catalogGrid) renderBooks();
    renderCart(); // Also refresh cart prices if visible
  });

  const renderBooks = async (filter = "all", search = "") => {
    if (!catalogGrid) return; // Guard clause

    // Only fetch if we don't have books or if we are refreshing
    if (allBooks.length === 0) {
      setLoading(catalogGrid, null, true);
      allBooks = await fetchBooks();
      setLoading(catalogGrid, null, false);
    }

    catalogGrid.innerHTML = "";

    let displayBooks = allBooks;

    // Filter Logic
    if (filter !== "all") {
      displayBooks = displayBooks.filter(b => b.category === filter);
    }

    // Search Logic
    if (search) {
      const lowerSearch = search.toLowerCase();
      displayBooks = displayBooks.filter(b =>
        b.title.toLowerCase().includes(lowerSearch) ||
        b.author.toLowerCase().includes(lowerSearch)
      );
    }

    if (displayBooks.length === 0) {
      catalogGrid.innerHTML = "<p>No books available.</p>";
      return;
    }

    displayBooks.forEach((book, index) => {
      const card = document.createElement("div");
      card.className = "book-card";
      card.style.animationDelay = `${index * 0.05}s`;

      let coverContent;
      if (book.image && book.image.startsWith("http")) {
        coverContent = `<div class="book-cover" style="background-image: url('${book.image}')">
                <span class="book-tag tag-${book.category}">${book.category}</span>
            </div>`;
      } else {
        coverContent = `<div class="book-cover">
                <i class="fas ${book.icon}"></i>
                <span class="book-tag tag-${book.category}">${book.category}</span>
            </div>`;
      }

      const isOutOfStock = parseInt(book.stock) <= 0;
      const stockLabel = isOutOfStock ? '<span style="color:#f43f5e;font-size:0.8rem;margin-left:auto">Out of Stock</span>' : '';
      const btnDisabled = isOutOfStock ? 'disabled style="opacity:0.5;cursor:not-allowed"' : '';

      card.innerHTML = `
            ${coverContent}
            <div class="book-info">
              <h3>${book.title}</h3>
              <p>by ${book.author}</p>
            </div>
            <div class="book-footer">
              <span class="book-price">${formatPrice(book.price)}</span>
              ${stockLabel}
              <div class="book-actions">
                <button class="action-btn buy" onclick="addToCart(${book.id})" ${btnDisabled}>
                    <i class="fas fa-cart-plus"></i> Add
                </button>
              </div>
            </div>
          `;
      catalogGrid.appendChild(card);
    });
  };


  window.handleBuy = async (bookId, title) => {
    if (!confirm(`Are you sure you want to buy "${title}"?`)) return;
    const user = getCurrentUser();
    if (!user) { alert("Please login first"); return; }

    try {
      const res = await fetch('api/buy_book.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ user_id: user.id, book_id: bookId })
      });
      const result = await res.json();
      if (result.success) {
        alert("Success! You bought " + title);
        renderBooks(); // Refresh to show updated stock if we were showing it
      } else {
        alert("Error: " + result.message);
      }
    } catch (e) { console.error(e); alert("Connection failed"); }
  };

  window.handleBorrow = async (bookId, title) => {
    if (!confirm(`Request to borrow "${title}"?`)) return;
    const user = getCurrentUser();
    if (!user) { alert("Please login first"); return; }

    try {
      const res = await fetch('api/borrow_book.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ user_id: user.id, book_id: bookId })
      });
      const result = await res.json();
      if (result.success) {
        alert(result.message);
      } else {
        alert("Error: " + result.message);
      }
    } catch (e) { console.error(e); alert("Connection failed"); }
  };

  // Initial render
  if (catalogGrid) renderBooks();

  // Filter Logic
  const chips = document.querySelectorAll(".chip");
  chips.forEach(chip => {
    chip.addEventListener("click", () => {
      chips.forEach(c => c.classList.remove("active"));
      chip.classList.add("active");
      renderBooks(chip.getAttribute("data-filter"), document.getElementById("bookSearch")?.value || "");
    });
  });

  // Search Logic
  const bookSearch = document.getElementById("bookSearch");
  if (bookSearch) {
    bookSearch.addEventListener("input", (e) => {
      const activeChip = document.querySelector(".chip.active");
      renderBooks(activeChip ? activeChip.getAttribute("data-filter") : "all", e.target.value);
    });
  }

  // --- List Book Wizard Logic ---
  const sellInputs = {
    title: document.getElementById("sellTitle"),
    author: document.getElementById("sellAuthor"),
    price: document.getElementById("sellPrice"),
    category: document.getElementById("sellCategory"),
    icon: document.getElementById("sellIcon"),
    description: document.getElementById("sellDescription")
  };

  const listForm = document.getElementById("listBookForm");

  // Stepper Navigation
  let currentStep = 1;
  const totalSteps = 3;

  window.nextStep = (targetStep) => {
    // Validation for Step 1
    if (currentStep === 1 && targetStep === 2) {
      if (!sellInputs.title.value || !sellInputs.author.value || !sellInputs.price.value) {
        alert("Please fill in all required fields.");
        return;
      }
    }

    showStep(targetStep);
  };

  window.prevStep = (targetStep) => {
    showStep(targetStep);
  };

  const showStep = (step) => {
    // Update Content
    document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
    document.getElementById(`step${step}`).classList.add('active');

    // Update Indicators
    document.querySelectorAll('.step-indicator').forEach(el => {
      const s = parseInt(el.getAttribute('data-step'));
      el.classList.remove('active', 'completed');
      if (s === step) el.classList.add('active');
      if (s < step) el.classList.add('completed');
    });

    currentStep = step;
  };

  if (listForm) {
    listForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const btn = document.getElementById("listBookBtn");
      setLoading(btn, null, true);

      const source = document.getElementById("imageSource").value;
      let finalImage = null;
      let finalIcon = "fa-book";

      if (source === "icon") {
        finalIcon = sellInputs.icon.value;
      } else {
        finalImage = source === "url" ? document.getElementById("sellImageUrl").value : currentImageData;
      }

      const newBookData = {
        title: sellInputs.title.value,
        author: sellInputs.author.value,
        category: sellInputs.category.value,
        price: parseFloat(sellInputs.price.value),
        icon: finalIcon,
        image: finalImage,
        description: sellInputs.description.value
      };

      const result = await addBookToDB(newBookData);
      setLoading(btn, null, false);

      if (result.success) {
        alert("🎉 Book listed for lending successfully!");
        listForm.reset();
        currentImageData = null;
        updatePreview();
        renderBooks();
        showStep(1); // Reset wizard
        document.querySelector('[data-view="catalog"]').click();
      } else {
        alert("Failed to list book: " + result.message);
      }
    });
  }

  // --- Auth Forms ---
  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    const submitBtn = document.getElementById("submitBtn");
    const loader = document.getElementById("loader");

    loginForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const username = document.getElementById("username").value;
      const password = document.getElementById("password").value;

      setLoading(submitBtn, loader, true);

      try {
        const response = await fetch("api/login.php", {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ username, password })
        });
        const result = await response.json();
        setLoading(submitBtn, loader, false);

        if (result.success) {
          setCurrentUser(result.data);
          window.location.href = "dashboard.php";
        } else {
          alert(result.message || "Invalid username or password!");
        }
      } catch (error) {
        setLoading(submitBtn, loader, false);
        alert("Connection error. Is the PHP server running?");
      }
    });
  }

  const registerForm = document.getElementById("registerForm");
  if (registerForm) {
    const registerBtn = document.getElementById("registerBtn");
    registerForm.addEventListener("submit", async (e) => {
      e.preventDefault();

      const username = document.getElementById("username").value;
      const fullname = document.getElementById("fullname").value;
      const password = document.getElementById("password").value;
      const confirmPassword = document.getElementById("confirmPassword").value;

      if (password !== confirmPassword) {
        alert("Passwords do not match!");
        return;
      }

      setLoading(registerBtn, null, true);

      try {
        const response = await fetch("api/register.php", {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ fullname, username, password })
        });
        const result = await response.json();
        setLoading(registerBtn, null, false);

        if (result.success) {
          alert("Account created successfully!");
          window.location.href = "index.php";
        } else {
          alert(result.message || "Registration failed!");
        }
      } catch (error) {
        setLoading(registerBtn, null, false);
        alert("Connection error. Is the PHP server running?");
      }
    });
  }

  const togglePassword = document.getElementById("togglePassword");
  const passwordInput = document.getElementById("password");
  if (togglePassword && passwordInput) {
    togglePassword.addEventListener("click", () => {
      const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
      passwordInput.setAttribute("type", type);
      const icon = togglePassword.querySelector("i");
      icon.classList.toggle("fa-eye");
      icon.classList.toggle("fa-eye-slash");
    });
  }

  // --- Simple Input Interaction ---
  const inputs = document.querySelectorAll(".input-field input, textarea");
  inputs.forEach((input) => {
    input.addEventListener("focus", () => {
      const parent = input.closest(".input-field") || input;
      parent.style.transform = "scale(1.02)";
      if (parent.classList.contains("input-field")) {
        parent.style.borderColor = "var(--primary)";
      }
    });
    input.addEventListener("blur", () => {
      const parent = input.closest(".input-field") || input;
      parent.style.transform = "scale(1)";
      if (parent.classList.contains("input-field")) {
        parent.style.borderColor = "var(--glass-border)";
      }
    });
  });

  // --- My Books Management ---
  window.renderMyBooks = async () => {
    const grid = document.getElementById("myBooksGrid");
    if (!grid) return;

    const user = getCurrentUser();
    if (!user) return;

    grid.innerHTML = '<div class="loader-container"><div class="loader" style="display:block"></div></div>';

    try {
      const res = await fetch(`api/get_my_books.php?user_id=${user.id}`);
      const result = await res.json();

      grid.innerHTML = "";

      if (result.success && result.data.length > 0) {
        result.data.forEach((book, index) => {
          const card = document.createElement("div");
          card.className = "book-card animate-fade-in";
          card.style.animationDelay = `${index * 0.05}s`;

          let actionBtn = "";
          if (book.type === "borrow") {
            actionBtn = `<button class="action-btn buy" onclick="handleReturn(${book.borrow_id}, '${book.title}')">
                            <i class="fas fa-undo"></i> Return
                         </button>`;
          } else if (book.type === "buy") {
            actionBtn = `<button class="action-btn borrow" onclick="handleRefund(${book.transaction_id}, '${book.title}')" style="background: rgba(244, 63, 94, 0.1); color: #f43f5e; border-color: rgba(244, 63, 94, 0.2)">
                            <i class="fas fa-hand-holding-dollar"></i> Refund
                         </button>`;
          }

          let coverContent;
          if (book.image && book.image.startsWith("http")) {
            coverContent = `<div class="book-cover" style="background-image: url('${book.image}')">
                    <span class="book-tag tag-${book.category}">${book.category}</span>
                </div>`;
          } else {
            coverContent = `<div class="book-cover">
                    <i class="fas ${book.icon || 'fa-book'}"></i>
                    <span class="book-tag tag-${book.category}">${book.category}</span>
                </div>`;
          }

          card.innerHTML = `
                ${coverContent}
                <div class="book-info">
                  <h3>${book.title}</h3>
                  <p>by ${book.author}</p>
                  <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 8px;">
                     ${book.type === 'borrow' ? `<i class="fas fa-clock"></i> Due: ${new Date(book.due_date).toLocaleDateString()}` : `<i class="fas fa-receipt"></i> Purchased`}
                  </div>
                </div>
                <div class="book-footer">
                  <div class="book-actions" style="width: 100%">
                    ${actionBtn}
                  </div>
                </div>
              `;
          grid.appendChild(card);
        });
      } else {
        grid.innerHTML = '<div class="empty-state" style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-muted);"><h3>No books in your collection</h3><p>Start borrowing or buying from the catalog!</p></div>';
      }
    } catch (e) {
      console.error(e);
      grid.innerHTML = '<p>Error loading your collection.</p>';
    }
  };

  window.handleReturn = async (borrowId, title) => {
    if (!confirm(`Are you sure you want to return "${title}"?`)) return;
    try {
      const res = await fetch('api/return_book.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ borrow_id: borrowId })
      });
      const result = await res.json();
      if (result.success) {
        alert("Success! Book returned.");
        renderMyBooks();
        allBooks = []; // Trigger refresh of catalog on next render
      } else {
        alert("Error: " + result.message);
      }
    } catch (e) { console.error(e); alert("Connection failed"); }
  };

  window.handleRefund = async (transactionId, title) => {
    if (!confirm(`Are you sure you want to refund "${title}"?`)) return;
    try {
      const res = await fetch('api/refund_book.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ transaction_id: transactionId })
      });
      const result = await res.json();
      if (result.success) {
        alert("Success! Refund processed.");
        renderMyBooks();
        allBooks = []; // Trigger refresh of catalog on next render
      } else {
        alert("Error: " + result.message);
      }
    } catch (e) { console.error(e); alert("Connection failed"); }
  };
});
