/**
 * PharmaPlus — Comprehensive JS Validation & Interactions
 * Pure JavaScript - Featuring SweetAlert2
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // --- UTILITIES ---
    const validateEmail = (email) => {
        return String(email)
            .toLowerCase()
            .match(/^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/);
    };

    // Mobile Sidebar Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const adminSidebar = document.querySelector('.admin-sidebar');
    if (mobileMenuBtn && adminSidebar) {
        mobileMenuBtn.addEventListener('click', () => {
            adminSidebar.classList.toggle('show');
        });
        // Click outside to close
        document.addEventListener('click', (e) => {
            if (!adminSidebar.contains(e.target) && !mobileMenuBtn.contains(e.target) && adminSidebar.classList.contains('show')) {
                adminSidebar.classList.remove('show');
            }
        });
    }

    const setError = (el, isValid, errorEl = null) => {
        if (isValid) {
            el.classList.remove('is-invalid');
            el.classList.add('is-valid');
            if (errorEl) errorEl.classList.add('d-none');
        } else {
            el.classList.add('is-invalid');
            el.classList.remove('is-valid');
            if (errorEl) errorEl.classList.remove('d-none');
        }
    };

    // AUTH VALIDATION MOVED TO INLINE SCRIPTS IN LOGIN.PHP AND REGISTER.PHP

    // --- SEARCH BAR VALIDATION ---
    const searchForm = document.getElementById('searchForm');
    if (searchForm) {
        const searchInput = document.getElementById('searchInput');
        const searchError = document.getElementById('searchError');

        searchForm.addEventListener('submit', (e) => {
            const query = searchInput.value.trim();
            if (query === "") {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Empty Search',
                    text: 'Please enter a keyword to search.',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });
            } else {
                // Let the natural form submission take place with action="search.php"
            }
        });
    }

    // --- CHECKOUT & PRESCRIPTION VALIDATION ---
    const checkoutForm = document.getElementById('checkoutForm');
    const placeOrderBtn = document.getElementById('placeOrderBtn');
    if (checkoutForm && placeOrderBtn) {
        const nameInput = document.getElementById('chkName');
        const phoneInput = document.getElementById('chkPhone');
        const addrInput = document.getElementById('chkAddress');
        const rxInput = document.getElementById('rxFile');
        const rxError = document.getElementById('rxFileError');
        const rxFileNameDisplay = document.getElementById('rxFileName');

        const checkCheckout = () => {
            const isNameValid = nameInput.value.trim() !== "";
            const isPhoneValid = /^[0-9]{10}$/.test(phoneInput.value);
            const isAddrValid = addrInput.value.trim() !== "";
            setError(nameInput, isNameValid);
            setError(phoneInput, isPhoneValid);
            setError(addrInput, isAddrValid);

            let isRxValid = true;
            if (rxInput && rxInput.files.length > 0) {
                const file = rxInput.files[0];
                const validTypes = ['image/jpeg', 'image/png', 'application/pdf'];
                if (!validTypes.includes(file.type) || file.size > 2 * 1024 * 1024) {
                    isRxValid = false;
                }
            }
            return isNameValid && isPhoneValid && isAddrValid && isRxValid;
        };

        placeOrderBtn.addEventListener('click', (e) => {
            if (checkCheckout()) {
                Swal.fire({
                    title: 'Place Order?',
                    text: "You won't be able to revert this!",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#2ecc71',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, Place Order!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire('Ordered!', 'Your order has been placed.', 'success').then(() => {
                            window.location.href = 'orders.php';
                        });
                    }
                });
            } else {
                Swal.fire('Incomplete Form', 'Please fix the errors before proceeding.', 'error');
            }
        });

        if (rxInput) {
            rxInput.addEventListener('change', () => {
                if (rxInput.files.length > 0) {
                    rxFileNameDisplay.innerText = rxInput.files[0].name;
                    rxFileNameDisplay.classList.add('text-primary');
                }
            });
        }
    }

    // --- ADMIN: ADD PRODUCT LOGIC ---
    const addProductForm = document.getElementById('addProductForm');
    const saveProductBtn = document.getElementById('saveProductBtn');
    if (addProductForm && saveProductBtn) {
        const catSelect = document.getElementById('pCat');
        const subCatSelect = document.getElementById('pSubCat');
        const imageInput = document.getElementById('pImage');
        const imagePreview = document.getElementById('pImagePreview');

        // Subcategory Data
        const subCats = {
            "1": ["Skin Care", "Hair Care", "Body Care"],
            "2": ["Oxygen Supplies", "Oximeters", "Glucometers"],
            "3": ["Multi Vitamins", "Herbal Supplements"],
            "4": ["Insulin Strips", "Monitors"]
        };

        catSelect.addEventListener('change', function() {
            const catId = this.value;
            subCatSelect.innerHTML = '<option value="">Select Sub-Category</option>';
            if (catId && subCats[catId]) {
                subCatSelect.disabled = false;
                subCats[catId].forEach(name => {
                    subCatSelect.innerHTML += `<option>${name}</option>`;
                });
            } else {
                subCatSelect.disabled = true;
            }
        });

        imageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.querySelector('img').src = e.target.result;
                    imagePreview.classList.remove('d-none');
                }
                reader.readAsDataURL(this.files[0]);
            }
        });

        saveProductBtn.addEventListener('click', () => {
            const name = document.getElementById('pName').value.trim();
            if (name === "" || catSelect.value === "") {
                Swal.fire('Oops!', 'Please fill in all required fields.', 'warning');
                return;
            }

            Swal.fire({
                title: 'Confirm New Product',
                text: `Add "${name}" to your inventory?`,
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#2ecc71',
                confirmButtonText: 'Yes, Add it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Success!', 'Product has been added to the catalog.', 'success').then(() => {
                        location.reload();
                    });
                }
            });
        });
    }

    // Categories and Sub-categories AJAX removed to support traditional page-based CRUD

    const saveBrandBtn = document.getElementById('saveBrandBtn');
    if (saveBrandBtn) {
        saveBrandBtn.addEventListener('click', () => {
            const name = document.getElementById('brandName').value.trim();
            if (name === "") return Swal.fire('Error', 'Brand name is required.', 'error');
            Swal.fire('Success!', `Brand "${name}" added successfully.`, 'success').then(() => location.reload());
        });
    }

    // --- CART FUNCTIONALITY ---
    const updateCartTotals = () => {
        let finalTotal = 0;
        document.querySelectorAll('.cart-item').forEach(item => {
            const qtyInput = item.querySelector('.cart-qty');
            const price = parseFloat(item.querySelector('.cart-qty-wrap').dataset.price);
            const qty = parseInt(qtyInput.value);
            const total = qty * price;
            item.querySelector('.item-total').innerText = total.toFixed(2);
            finalTotal += total;
        });
        const finalTotalEl = document.getElementById('cartFinalTotal');
        if (finalTotalEl) {
            const delivery = finalTotal > 499 ? 0 : 50;
            finalTotalEl.innerText = (finalTotal + delivery).toLocaleString(undefined, {minimumFractionDigits: 2});
        }
    };

    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.cart-qty');
            let val = parseInt(input.value);
            if (this.dataset.action === 'plus') input.value = val + 1;
            else if (val > 1) input.value = val - 1;
            updateCartTotals();
        });
    });

    // Wishlist Toggle (AJAX Sync)
    document.querySelectorAll('.wishlist-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            if (!productId) return;

            const icon = this.querySelector('i');
            const isActive = icon.classList.contains('far'); // far = not active, fas = active

            // Optimistic UI update
            icon.classList.toggle('far');
            icon.classList.toggle('fas');
            icon.classList.toggle('text-danger');
            this.classList.toggle('active');

            // AJAX call
            fetch('actions/wishlist_toggle.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `product_id=${productId}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: data.action === 'added' ? 'Added to Wishlist' : 'Removed from Wishlist',
                        toast: true,
                        position: 'top-end',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    // If on wishlist page, remove the item from view
                    if (data.action === 'removed' && window.location.pathname.includes('wishlist.php')) {
                        const card = this.closest('[id^="wish-item-"]');
                        if (card) {
                            card.style.opacity = '0';
                            setTimeout(() => card.remove(), 300);
                        }
                    }
                } else {
                    // Revert if error
                    icon.classList.toggle('far');
                    icon.classList.toggle('fas');
                    icon.classList.toggle('text-danger');
                    this.classList.toggle('active');
                    Swal.fire('Oops!', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Error', 'Something went wrong.', 'error');
            });
        });
    });

    // ============================================================
    // ADMIN: ACTION BUTTONS — Delete/Edit/View for table rows
    // ============================================================

    // --- PRODUCT DELETE BUTTONS ---
    document.querySelectorAll('.action-delete').forEach(btn => {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const name = row ? (row.querySelector('strong')?.textContent?.trim() || 'this item') : 'this item';
            Swal.fire({
                icon: 'warning',
                title: 'Delete Item?',
                html: `Are you sure you want to delete:<br><strong>"${name}"</strong>?<br><small class="text-muted">This action cannot be undone.</small>`,
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-trash me-1"></i> Yes, Delete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#dc3545',
                focusCancel: true,
            }).then(result => {
                if (result.isConfirmed) {
                    const id = btn.getAttribute('data-id');
                    if(id) {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = window.location.pathname;
                        
                        const actionInput = document.createElement('input');
                        actionInput.type = 'hidden';
                        const isCustomer = window.location.pathname.includes('customers.php');
                        actionInput.name = isCustomer ? 'delete_customer' : 'delete_product';
                        actionInput.value = '1';
                        form.appendChild(actionInput);

                        const idInput = document.createElement('input');
                        idInput.type = 'hidden';
                        idInput.name = 'id';
                        idInput.value = id;
                        form.appendChild(idInput);
                        
                        document.body.appendChild(form);
                        form.submit();
                    } else {
                        // For generic mock records that don't have IDs
                        if (row) {
                            row.style.transition = 'opacity 0.4s';
                            row.style.opacity = '0';
                            setTimeout(() => row.remove(), 400);
                        }
                        Swal.fire({ icon: 'success', title: 'Deleted!', text: `"${name}" has been removed.`, timer: 2000, showConfirmButton: false });
                    }
                }
            });
        });
    });

    // --- PRODUCT EDIT BUTTONS (opens existing modal) ---
    document.querySelectorAll('.action-edit').forEach(btn => {
        // Only for product rows (admin-table rows) — blog page has its own handlers
        if (btn.closest('#addProductModal') || btn.getAttribute('onclick')) return;
        btn.addEventListener('click', function() {
            const addModal = document.getElementById('addProductModal');
            if (addModal) {
                // Populate fields from data attributes
                document.getElementById('pId').value = this.getAttribute('data-id');
                document.getElementById('pName').value = this.getAttribute('data-name');
                document.getElementById('pDesc').value = this.getAttribute('data-desc');
                document.getElementById('pCat').value = this.getAttribute('data-cat');
                document.getElementById('pBrand').value = this.getAttribute('data-brand');
                document.getElementById('pPrice').value = this.getAttribute('data-price');
                document.getElementById('pStock').value = this.getAttribute('data-stock');
                document.getElementById('pRx').checked = this.getAttribute('data-rx') == '1';

                // Handle sub-category (simple check for now)
                const subCatSelect = document.getElementById('pSubCat');
                const subCatId = this.getAttribute('data-subcat');
                if (subCatId) {
                    subCatSelect.disabled = false;
                    // We'd ideally fetch subcats here if dynamic, but let's at least enable it 
                    // or just set value if options exist
                }

                addModal.querySelector('.modal-title').innerHTML =
                    '<i class="fas fa-edit text-primary me-2"></i> Edit Product';
                document.getElementById('saveProductBtn').textContent = 'Update Product';
                new bootstrap.Modal(addModal).show();
            }
        });
    });

    // --- RESET MODAL FOR NEW PRODUCT ---
    const addProductBtn = document.getElementById('addProductBtn');
    if (addProductBtn) {
        addProductBtn.addEventListener('click', function() {
            const form = document.getElementById('addProductForm');
            if (form) {
                form.reset();
                document.getElementById('pId').value = '0';
                const modal = document.getElementById('addProductModal');
                modal.querySelector('.modal-title').innerHTML = 
                    '<i class="fas fa-plus-circle text-primary me-2"></i> Add New Product';
                document.getElementById('saveProductBtn').textContent = 'Create Product';
                
                // Disable subcat until category is selected
                document.getElementById('pSubCat').disabled = true;
                document.getElementById('pSubCat').innerHTML = '<option value="">Select Category First</option>';
            }
        });
    }

    // --- VIEW BUTTONS ---
    document.querySelectorAll('.action-view').forEach(btn => {
        if (btn.getAttribute('href') && btn.getAttribute('href') !== '#') return; // already a link (blogs page)
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            if (!row) return;
            const cells = row.querySelectorAll('td');
            let details = '';
            cells.forEach((td, i) => {
                if (i < cells.length - 1) {
                    const label = document.querySelectorAll('.admin-table thead th')[i]?.textContent?.trim() || `Field ${i+1}`;
                    const val = td.textContent.trim();
                    if (val && val !== '—') details += `<tr><td class="fw-700 text-muted pe-3" style="font-size:.82rem;white-space:nowrap;">${label}</td><td style="font-size:.88rem;">${val}</td></tr>`;
                }
            });
            Swal.fire({
                title: '<strong>Record Details</strong>',
                html: `<table class="table table-sm table-borderless m-0 text-start">${details}</table>`,
                showConfirmButton: true,
                confirmButtonText: 'Close',
                confirmButtonColor: 'var(--primary)',
                width: 500,
            });
        });
    });

    // --- ORDER STATUS CHANGE ---
    document.querySelectorAll('.admin-table select').forEach(sel => {
        sel.addEventListener('change', function(e) {
            const newStatus = this.value;
            const row = this.closest('tr');
            const orderId = row?.querySelector('strong')?.textContent?.trim() || 'this order';
            // Only capture if it's not our blog category filter (usually single table page anyway, but safety check)
            if (this.id === 'catFilter' || this.id === 'blogStatus') return;
            
            Swal.fire({
                icon: 'question',
                title: 'Update Order Status?',
                html: `Set <strong>${orderId}</strong> to <strong>"${newStatus}"</strong>?`,
                showCancelButton: true,
                confirmButtonText: 'Yes, Update',
                cancelButtonText: 'Cancel',
                confirmButtonColor: 'var(--primary)',
            }).then(r => {
                if (r.isConfirmed) {
                    if (this.form) {
                        this.form.submit();
                    } else {
                        Swal.fire({ icon:'success', title:'Status Updated!', text:`${orderId} → ${newStatus}`, timer:1800, showConfirmButton:false });
                    }
                } else {
                    // Revert select
                    this.value = this.getAttribute('data-prev') || this.options[0].value;
                }
            });
        });
        // Store original value
        sel.setAttribute('data-prev', sel.value);
    });

    // --- DETAILS BUTTON (orders page) ---
    document.querySelectorAll('.admin-table tbody .btn-primary, .admin-table tbody .btn-sm.btn-primary').forEach(btn => {
        if (btn.closest('th')) return;
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const orderId = row?.querySelector('strong')?.textContent?.trim() || 'Order';
            const amount = row?.querySelectorAll('td')[4]?.textContent?.trim() || '';
            const customer = row?.querySelector('strong.text-dark')?.textContent?.trim() || 'Customer';
            Swal.fire({
                icon: 'info',
                title: `📦 ${orderId}`,
                html: `
                    <div class="text-start">
                        <div class="mb-2"><strong>Customer:</strong> ${customer}</div>
                        <div class="mb-2"><strong>Amount:</strong> ${amount}</div>
                        <div class="mb-2"><strong>Payment:</strong> Prepaid (Online)</div>
                        <div class="mb-2"><strong>Delivery Address:</strong> 123, Sample Street, Mumbai 400001</div>
                        <div class="mb-2"><strong>Contact:</strong> +91 9876543210</div>
                        <hr>
                        <div class="small text-muted">Estimated delivery: 2-4 business days</div>
                    </div>`,
                showConfirmButton: true,
                confirmButtonText: 'Close',
                confirmButtonColor: 'var(--primary)',
                width: 480
            });
        });
    });

    // --- CATEGORY EDIT/DELETE (categories table) ---
    document.querySelectorAll('.action-delete-cat').forEach(btn => {
        btn.addEventListener('click', function() {
            const name = this.getAttribute('data-name');
            Swal.fire({
                icon: 'warning',
                title: 'Delete Category?',
                html: `Delete <strong>"${name}"</strong>?<br><small class="text-danger">All sub-categories and associated products will be affected.</small>`,
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-trash me-1"></i>Delete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#dc3545',
                focusCancel: true,
            }).then(r => {
                if (r.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = 'categories.php';
                    
                    const actionInput = document.createElement('input');
                    actionInput.type = 'hidden';
                    actionInput.name = 'delete_cat';
                    actionInput.value = '1';
                    form.appendChild(actionInput);

                    const nameInput = document.createElement('input');
                    nameInput.type = 'hidden';
                    nameInput.name = 'name';
                    nameInput.value = name;
                    form.appendChild(nameInput);
                    
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });

    document.querySelectorAll('.action-btns .btn-outline-primary').forEach(btn => {
        if (btn.closest('.modal')) return;
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const name = row?.querySelector('td:first-child')?.textContent?.trim() || '';
            const modal = document.getElementById('addCatModal') || document.getElementById('addBrandModal');
            if (modal && name) {
                const input = modal.querySelector('input[type="text"]');
                if (input) input.value = name;
                modal.querySelector('.modal-title').textContent = `Edit: ${name}`;
                new bootstrap.Modal(modal).show();
            }
        });
    });

});

