document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById('confirmationModal');
  if (!modal) return;

  const confirmLink = document.getElementById('confirmLink');
  const cancelButton = document.getElementById('cancelButton');
  const removeButtons = document.querySelectorAll('.btn-remove');
  const modalText = modal.querySelector('p');

  function showConfirmationModal(id, type) {
    let url = '';
    let message =
      'Are you sure you want to remove this item? This action cannot be undone.';

    if (type === 'user') {
      url = `index.php?action=remove_user&id=${id}`;
      message =
        'Are you sure you want to remove this user? This action cannot be undone.';
    } else if (type === 'category') {
      url = `index.php?action=remove_category&id=${id}`;
      message =
        'Are you sure you want to remove this category? Removing a category might affect associated products.';
    }

    if (confirmLink) {
      confirmLink.href = url;
    }
    if (modalText) {
      modalText.textContent = message;
    }

    modal.classList.add('show');
  }

  function hideConfirmationModal() {
    modal.classList.remove('show');
  }

  removeButtons.forEach((button) => {
    button.addEventListener('click', (event) => {
      const target = event.currentTarget;
      const userId = target.dataset.userId;
      const categoryId = target.dataset.categoryId;

      if (userId) {
        showConfirmationModal(userId, 'user');
      } else if (categoryId) {
        showConfirmationModal(categoryId, 'category');
      }
    });
  });

  if (cancelButton) {
    cancelButton.addEventListener('click', hideConfirmationModal);
  }

  modal.addEventListener('click', (event) => {
    if (event.target === modal) {
      hideConfirmationModal();
    }
  });
});

const newCategoryModal = document.getElementById('newCategoryModal');
if (newCategoryModal) {
  const newCategoryBtn = document.getElementById('newCategoryBtn');
  const cancelNewCategoryBtn = document.getElementById('cancelNewCategory');

  function showNewCategoryModal() {
    newCategoryModal.classList.add('show');
  }

  function hideNewCategoryModal() {
    newCategoryModal.classList.remove('show');
  }

  if (newCategoryBtn) {
    newCategoryBtn.addEventListener('click', showNewCategoryModal);
  }

  if (cancelNewCategoryBtn) {
    cancelNewCategoryBtn.addEventListener('click', hideNewCategoryModal);
  }

  newCategoryModal.addEventListener('click', (event) => {
    if (event.target === newCategoryModal) {
      hideNewCategoryModal();
    }
  });
}
