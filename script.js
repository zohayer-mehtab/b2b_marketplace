document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById('confirmationModal');
  if (!modal) return;

  const confirmActionBtn = document.getElementById('confirmAction');
  const cancelButton = document.getElementById('cancelButton');
  const modalTextEl = document.getElementById('modalText');
  const modalTitleEl = document.getElementById('modalTitle');
  
  let confirmCallback = null;

  function showModal(title, text, onConfirm) {
    if (modalTitleEl) modalTitleEl.textContent = title;
    if (modalTextEl) modalTextEl.textContent = text;
    confirmCallback = onConfirm;
    modal.classList.add('show');
  }

  function hideModal() {
    modal.classList.remove('show');
    confirmCallback = null;
  }

  document.querySelectorAll('.btn-remove').forEach((button) => {
    button.addEventListener('click', (event) => {
      event.preventDefault();
      const target = event.currentTarget;
      const productId = target.dataset.productId;
      const userId = target.dataset.userId;
      const categoryId = target.dataset.categoryId;

      let title = 'Confirm Deletion';
      let message = 'Are you sure you want to remove this item? This action cannot be undone.';
      let url = '#';

      if (productId) {
        message = 'Are you sure you want to remove this product? This action cannot be undone.';
        url = `index.php?action=remove_product&id=${productId}`;
      } else if (userId) {
        message = 'Are you sure you want to remove this user? This action cannot be undone.';
        url = `index.php?action=remove_user&id=${userId}`;
      } else if (categoryId) {
        message = 'Are you sure you want to remove this category? Removing a category might affect associated products.';
         url = `index.php?action=remove_category&id=${categoryId}`;
      }

      showModal(title, message, () => {
        window.location.href = url;
      });
    });
  });
  
  document.querySelectorAll('.update-status-form, .update-quantity-form, .update-approval-form').forEach(form => {
      form.addEventListener('submit', function(event) {
          event.preventDefault();
          const currentForm = this;
          let title = 'Confirm Action';
          let message = 'Are you sure you want to proceed?';

          if (currentForm.classList.contains('update-status-form')) {
              title = 'Confirm Status Change';
              message = 'Are you sure you want to update the status for this order?';
          } else if (currentForm.classList.contains('update-quantity-form')) {
              title = 'Confirm Quantity Update';
              message = 'Are you sure you want to update the quantity for this product?';
          } else if (currentForm.classList.contains('update-approval-form')) {
              title = 'Confirm Approval Status Change';
              message = 'Are you sure you want to update the approval status for this product?';
          }
          
          showModal(title, message, () => {
              currentForm.submit();
          });
      });
  });

  if (confirmActionBtn) {
    confirmActionBtn.addEventListener('click', () => {
      if (typeof confirmCallback === 'function') {
        confirmCallback();
      }
      hideModal();
    });
  }

  if (cancelButton) {
    cancelButton.addEventListener('click', hideModal);
  }
  
  modal.addEventListener('click', (event) => {
    if (event.target === modal) {
      hideModal();
    }
  });

  const newCategoryModal = document.getElementById('newCategoryModal');
  if (newCategoryModal) {
    const newCategoryBtn = document.getElementById('newCategoryBtn');
    const cancelNewCategoryBtn = document.getElementById('cancelNewCategory');

    function showNewCategoryModal() { newCategoryModal.classList.add('show'); }
    function hideNewCategoryModal() { newCategoryModal.classList.remove('show'); }

    if (newCategoryBtn) newCategoryBtn.addEventListener('click', showNewCategoryModal);
    if (cancelNewCategoryBtn) cancelNewCategoryBtn.addEventListener('click', hideNewCategoryModal);
    
    newCategoryModal.addEventListener('click', (event) => {
      if (event.target === newCategoryModal) hideNewCategoryModal();
    });
  }
});
