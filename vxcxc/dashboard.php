<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookHub Dashboard | Your Premium Library</title>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="dashboard.css?v=<?php echo time(); ?>">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/your-font-awesome-kit.js" crossorigin="anonymous"></script>
</head>

<body class="dashboard-body">
    <div class="background-container">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <aside class="sidebar">
        <div class="sidebar-logo">
            <i class="fas fa-book-open"></i>
            <span>BookHub</span>
        </div>
        <nav class="sidebar-nav">
            <a href="#" class="nav-item active" data-view="catalog">
                <i class="fas fa-th-large"></i>
                <span>Catalog</span>
            </a>
            <a href="#" class="nav-item" data-view="sell">
                <i class="fas fa-plus-circle"></i>
                <span>List Book</span>
            </a>
            <a href="#" class="nav-item" data-view="my-books">
                <i class="fas fa-bookmark"></i>
                <span>My Books</span>
            </a>
            <a href="#" class="nav-item" data-view="settings">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
            <a href="admin.php" class="nav-item">
                <i class="fas fa-user-shield"></i>
                <span>Admin Panel</span>
            </a>
            <div class="nav-divider"></div>
            <a href="index.php" class="nav-item logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <header class="dashboard-header">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Search books, authors, or ISBN...">
            </div>
            <div class="header-user">
                <!-- Cart Icon -->
                <div class="cart-icon-wrapper" onclick="toggleCart()">
                    <i class="fas fa-shopping-basket"></i>
                    <span class="cart-badge" id="cartCount">0</span>
                </div>
                <div class="user-info">
                    <span class="user-name" id="userDisplay">Loading...</span>
                    <span class="user-role" id="roleDisplay">Member</span>
                </div>
                <div class="user-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
        </header>

        <!-- Cart Drawer/Modal -->
        <div class="cart-overlay" id="cartOverlay" onclick="toggleCart()"></div>
        <div class="cart-drawer" id="cartDrawer">
            <div class="cart-header">
                <h3><i class="fas fa-shopping-basket"></i> Your Cart</h3>
                <button class="close-btn" onclick="toggleCart()"><i class="fas fa-times"></i></button>
            </div>
            <div class="cart-body" id="cartItems">
                <!-- Cart items will be injected here -->
                <div class="empty-cart-msg">Your cart is empty</div>
            </div>
            <div class="cart-footer">
                <div class="cart-setting">
                    <label>Borrow Duration:</label>
                    <select id="borrowDuration">
                        <option value="3">3 Days</option>
                        <option value="7" selected>7 Days</option>
                        <option value="14">14 Days</option>
                        <option value="30">30 Days</option>
                    </select>
                </div>
                <div class="cart-total">
                    <span>Total Items:</span>
                    <span id="cartTotalItems">0</span>
                </div>
                <button class="checkout-btn" onclick="checkout()">
                    Confirm Borrow <i class="fas fa-check-circle"></i>
                </button>
            </div>
        </div>

        <section id="catalogView" class="view-section active">
            <!-- Hero Banner -->
            <div class="hero-banner">
                <div class="hero-content">
                    <span class="badge">Featured Selection</span>
                    <h1>The Cosmic Frontier</h1>
                    <p>Unlock the mysteries of the multiverse in this month's top-rated scientific epic. Immerse
                        yourself in a journey beyond time and space.</p>
                    <div class="hero-actions">
                        <button class="submit-btn">Read Preview</button>
                        <button class="action-btn borrow">Add to List</button>
                    </div>
                </div>
                <div class="hero-visual">
                    <i class="fas fa-rocket floating"></i>
                </div>
            </div>

            <div class="section-header">
                <h2>Explore Collection</h2>
                <div class="filter-chips">
                    <button class="chip active" data-filter="all">All</button>
                    <button class="chip" data-filter="fiction">Fiction</button>
                    <button class="chip" data-filter="science">Science</button>
                    <button class="chip" data-filter="history">History</button>
                    <button class="chip" data-filter="fantasy">Fantasy</button>
                </div>
            </div>
            <div id="bookGrid" class="book-grid">
                <!-- Books will be injected here -->
            </div>
        </section>

        <!-- Sell Book Section -->
        <!-- Lend Book Section (Wizard) -->
        <section id="sellView" class="view-section animate-fade-in">
            <div class="merchant-header">
                <h2>Lend Your Book</h2>
                <p>Share your collection with the community. Follow the steps below.</p>
            </div>

            <!-- Stepper Indicators -->
            <div class="stepper-wrapper">
                <div class="stepper-header">
                    <div class="step-indicator active" data-step="1">
                        <div class="step-circle">1</div>
                        <div class="step-label">Details</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="step-indicator" data-step="2">
                        <div class="step-circle">2</div>
                        <div class="step-label">Visuals</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="step-indicator" data-step="3">
                        <div class="step-circle">3</div>
                        <div class="step-label">Confirm</div>
                    </div>
                </div>

                <div class="merchant-container">
                    <!-- Preview Side -->
                    <div class="merchant-preview">
                        <div class="preview-sticky">
                            <h3>Live Preview</h3>
                            <p>This is how your listing will appear</p>

                            <div class="preview-card-wrapper animate-scale-in delay-2">
                                <div class="book-card" id="livePreviewCard">
                                    <div class="book-cover">
                                        <i class="fas fa-book" id="previewIcon"></i>
                                        <span class="book-tag tag-fiction" id="previewCategoryTag">Category</span>
                                    </div>
                                    <div class="book-info">
                                        <h3 id="previewTitle">Your Book Title</h3>
                                        <p>by <span id="previewAuthor">Author Name</span></p>
                                    </div>
                                    <div class="book-footer">
                                        <span class="book-price">$<span id="previewPrice">0.00</span></span>
                                        <div class="book-actions">
                                            <button class="action-btn buy">Lend</button>
                                            <button class="action-btn borrow">Details</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="preview-badge">Lending</div>
                            </div>
                        </div>
                    </div>

                    <!-- Steps Form -->
                    <div class="merchant-form glass-card animate-fade-in delay-1">
                        <form id="listBookForm">
                            <!-- Step 1: Details -->
                            <div class="step-content active" id="step1">
                                <div class="form-grid">
                                    <div class="input-group full-width">
                                        <label for="sellTitle">Book Title</label>
                                        <div class="input-field">
                                            <i class="fas fa-heading"></i>
                                            <input type="text" id="sellTitle" placeholder="e.g. The Art of Coding"
                                                required>
                                        </div>
                                    </div>
                                    <div class="input-group">
                                        <label for="sellAuthor">Author Name</label>
                                        <div class="input-field">
                                            <i class="fas fa-pen-nib"></i>
                                            <input type="text" id="sellAuthor" placeholder="e.g. John Doe" required>
                                        </div>
                                    </div>
                                    <div class="input-group">
                                        <label for="sellPrice">Value / Deposit ($)</label>
                                        <div class="input-field">
                                            <i class="fas fa-tag"></i>
                                            <input type="number" step="0.01" id="sellPrice" placeholder="19.99"
                                                required>
                                        </div>
                                    </div>
                                    <div class="input-group">
                                        <label for="sellCategory">Category</label>
                                        <div class="input-field">
                                            <i class="fas fa-layer-group"></i>
                                            <select id="sellCategory" required>
                                                <option value="fiction">Fiction</option>
                                                <option value="science">Science</option>
                                                <option value="fantasy">Fantasy</option>
                                                <option value="history">History</option>
                                                <option value="education">Education</option>
                                                <option value="comic">Comic</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="step-actions">
                                    <button type="button" class="action-btn next-btn" onclick="nextStep(2)">Next <i
                                            class="fas fa-arrow-right"></i></button>
                                </div>
                            </div>

                            <!-- Step 2: Visuals -->
                            <div class="step-content" id="step2">
                                <div class="form-grid">
                                    <div class="input-group full-width">
                                        <label for="imageSource">Thumbnail Source</label>
                                        <div class="input-field">
                                            <i class="fas fa-photo-film"></i>
                                            <select id="imageSource">
                                                <option value="icon">Standard Icon</option>
                                                <option value="url">Web Image URL</option>
                                                <option value="file">Upload Local File</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div id="iconInputGroup" class="input-group full-width">
                                        <label for="sellIcon">Choose Icon</label>
                                        <div class="input-field">
                                            <i class="fas fa-icons"></i>
                                            <select id="sellIcon">
                                                <option value="fa-book">Classic Book</option>
                                                <option value="fa-rocket">Sci-Fi Rocket</option>
                                                <option value="fa-dragon">Fantasy Dragon</option>
                                                <option value="fa-brain">Academic Brain</option>
                                                <option value="fa-atom">Science Atom</option>
                                                <option value="fa-masks-theater">Theater/Drama</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div id="urlInputGroup" class="input-group full-width" style="display: none;">
                                        <label for="sellImageUrl">Image URL</label>
                                        <div class="input-field">
                                            <i class="fas fa-link"></i>
                                            <input type="url" id="sellImageUrl"
                                                placeholder="https://example.com/cover.jpg">
                                        </div>
                                    </div>

                                    <div id="fileInputGroup" class="input-group full-width" style="display: none;">
                                        <label for="sellImageFile">Upload Image</label>
                                        <div class="input-field">
                                            <i class="fas fa-cloud-arrow-up"></i>
                                            <input type="file" id="sellImageFile" accept="image/*">
                                        </div>
                                    </div>
                                </div>
                                <div class="step-actions">
                                    <button type="button" class="action-btn prev-btn" onclick="prevStep(1)"><i
                                            class="fas fa-arrow-left"></i> Back</button>
                                    <button type="button" class="action-btn next-btn" onclick="nextStep(3)">Next <i
                                            class="fas fa-arrow-right"></i></button>
                                </div>
                            </div>

                            <!-- Step 3: Confirm -->
                            <div class="step-content" id="step3">
                                <div class="form-grid">
                                    <div class="input-group full-width">
                                        <label for="sellDescription">Detailed Description</label>
                                        <div class="input-field">
                                            <textarea id="sellDescription" rows="6"
                                                placeholder="Describe condition, summary, or lending terms..."></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="step-actions">
                                    <button type="button" class="action-btn prev-btn" onclick="prevStep(2)"><i
                                            class="fas fa-arrow-left"></i> Back</button>
                                    <button type="submit" class="submit-btn" id="listBookBtn">
                                        <span>List for Lending</span>
                                        <i class="fas fa-hand-holding-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- My Books View -->
        <section id="my-booksView" class="view-section animate-fade-in">
            <div class="section-header">
                <div>
                    <h2>My Collection</h2>
                    <p>Manage your borrowed and purchased books</p>
                </div>
            </div>
            <div id="myBooksGrid" class="book-grid">
                <!-- My books will be loaded here -->
            </div>
        </section>

        <!-- Settings View -->
        <section id="settingsView" class="view-section animate-fade-in">
            <div class="section-header">
                <h2>Settings</h2>
            </div>

            <div class="glass-card" style="padding: 30px; max-width: 800px; margin: 0 auto;">
                <!-- Language Settings -->
                <div class="setting-item" style="margin-bottom: 30px;">
                    <div style="display: flex; gap: 15px; align-items: center; margin-bottom: 15px;">
                        <div class="setting-icon"
                            style="background: rgba(99, 102, 241, 0.2); color: #6366f1; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 1.1rem; margin-bottom: 4px;">Language</h3>
                            <p style="color: var(--text-muted); font-size: 0.9rem;">Choose your preferred language</p>
                        </div>
                    </div>
                    <!-- Hidden Google Widget -->
                    <!-- Hidden Google Widget -->
                    <div id="google_translate_element" style="visibility:hidden; height:0; overflow:hidden;"></div>

                    <!-- Custom Language Grid -->
                    <div class="language-grid"
                        style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 15px;">
                        <div class="lang-card" onclick="selectLanguage('en')">
                            <img src="https://flagcdn.com/w80/us.png" alt="English" class="lang-flag-img">
                            <span class="lang-name">English</span>
                        </div>
                        <div class="lang-card" onclick="selectLanguage('th')">
                            <img src="https://flagcdn.com/w80/th.png" alt="Thai" class="lang-flag-img">
                            <span class="lang-name">Thai</span>
                        </div>
                        <div class="lang-card" onclick="selectLanguage('zh-CN')">
                            <img src="https://flagcdn.com/w80/cn.png" alt="Chinese" class="lang-flag-img">
                            <span class="lang-name">Chinese</span>
                        </div>
                        <div class="lang-card" onclick="selectLanguage('ja')">
                            <img src="https://flagcdn.com/w80/jp.png" alt="Japanese" class="lang-flag-img">
                            <span class="lang-name">Japanese</span>
                        </div>
                        <div class="lang-card" onclick="selectLanguage('ko')">
                            <img src="https://flagcdn.com/w80/kr.png" alt="Korean" class="lang-flag-img">
                            <span class="lang-name">Korean</span>
                        </div>
                        <div class="lang-card" onclick="selectLanguage('fr')">
                            <img src="https://flagcdn.com/w80/fr.png" alt="French" class="lang-flag-img">
                            <span class="lang-name">French</span>
                        </div>
                        <div class="lang-card" onclick="selectLanguage('de')">
                            <img src="https://flagcdn.com/w80/de.png" alt="German" class="lang-flag-img">
                            <span class="lang-name">German</span>
                        </div>
                        <div class="lang-card" onclick="selectLanguage('ru')">
                            <img src="https://flagcdn.com/w80/ru.png" alt="Russian" class="lang-flag-img">
                            <span class="lang-name">Russian</span>
                        </div>
                    </div>
                </div>

                <div class="nav-divider"></div>

                <!-- Appearance Settings -->
                <div class="setting-item" style="margin-bottom: 30px;">
                    <div style="display: flex; gap: 15px; align-items: center; margin-bottom: 15px;">
                        <div class="setting-icon"
                            style="background: rgba(236, 72, 153, 0.2); color: #ec4899; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-palette"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 1.1rem; margin-bottom: 4px;">Appearance</h3>
                            <p style="color: var(--text-muted); font-size: 0.9rem;">Customize accent color</p>
                        </div>
                    </div>
                    <div class="color-options" style="display: flex; gap: 15px;">
                        <button class="color-btn active" onclick="setAccent('#6366f1')"
                            style="background: #6366f1; width: 30px; height: 30px; border-radius: 50%; border: 2px solid #fff; cursor: pointer;"></button>
                        <button class="color-btn" onclick="setAccent('#a855f7')"
                            style="background: #a855f7; width: 30px; height: 30px; border-radius: 50%; border: none; cursor: pointer; opacity: 0.7;"></button>
                        <button class="color-btn" onclick="setAccent('#f43f5e')"
                            style="background: #f43f5e; width: 30px; height: 30px; border-radius: 50%; border: none; cursor: pointer; opacity: 0.7;"></button>
                        <button class="color-btn" onclick="setAccent('#10b981')"
                            style="background: #10b981; width: 30px; height: 30px; border-radius: 50%; border: none; cursor: pointer; opacity: 0.7;"></button>
                    </div>
                </div>

                <div class="nav-divider"></div>

                <!-- Custom Background Settings -->
                <div class="setting-item" style="margin-bottom: 30px;">
                    <div style="display: flex; gap: 15px; align-items: center; margin-bottom: 15px;">
                        <div class="setting-icon"
                            style="background: rgba(59, 130, 246, 0.2); color: #3b82f6; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-image"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 1.1rem; margin-bottom: 4px;">Custom Background</h3>
                            <p style="color: var(--text-muted); font-size: 0.9rem;">Upload your own wallpaper</p>
                        </div>
                    </div>
                    <div class="input-field" style="width: 100%;">
                        <i class="fas fa-upload"></i>
                        <input type="file" id="bgUpload" accept="image/*,video/*">
                    </div>
                    <button class="action-btn" onclick="resetBackground()"
                        style="margin-top: 10px; width: 100%; justify-content: center; background: rgba(244, 63, 94, 0.1); color: #f43f5e; border: 1px solid rgba(244, 63, 94, 0.2);">
                        <i class="fas fa-trash-alt"></i> Reset to Default
                    </button>
                </div>

                <div class="nav-divider"></div>

                <!-- Notification Settings -->
                <div class="setting-item">
                    <div style="display: flex; gap: 15px; align-items: center; justify-content: space-between;">
                        <div style="display: flex; gap: 15px; align-items: center;">
                            <div class="setting-icon"
                                style="background: rgba(16, 185, 129, 0.2); color: #10b981; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 1.1rem; margin-bottom: 4px;">Notifications</h3>
                                <p style="color: var(--text-muted); font-size: 0.9rem;">Email updates about your books
                                </p>
                            </div>
                        </div>
                        <label class="switch"
                            style="position: relative; display: inline-block; width: 50px; height: 26px;">
                            <input type="checkbox" checked>
                            <span class="slider round"
                                style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(255,255,255,0.1); border-radius: 34px; transition: .4s;"></span>
                            <span class="slider-thumb"
                                style="position: absolute; content: ''; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: white; border-radius: 50%; transition: .4s;"></span>
                        </label>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div id="bookModal" class="modal">
        <div class="modal-content glass-card animate-scale-in">
            <!-- Modal details injected here -->
        </div>
    </div>

    <script src="db.js"></script>
    <script src="translate.js"></script>
    <script src="script.js"></script>
</body>

</html>