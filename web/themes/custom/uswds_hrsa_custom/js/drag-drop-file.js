(function (Drupal) {
  Drupal.behaviors.dragDropFileUpload = {
    attach: function (context) {
      const fileInputs = context.querySelectorAll('input[type="file"].form-file');

      fileInputs.forEach((fileInput) => {
        if (fileInput.dataset.dragDropProcessed) {
          return; // Skip already processed inputs
        }
        fileInput.dataset.dragDropProcessed = true;

        // Create drag-drop zone and wrapper
        const wrapper = document.createElement('div');
        wrapper.className = 'drag-drop-wrapper';

        const dropZone = document.createElement('div');
        dropZone.className = 'drag-drop-zone';
        dropZone.innerHTML = 'Drag file(s) here or <a href="#">choose from folder</a>';

        // Add drop zone, input, and file list to the wrapper
        fileInput.parentNode.insertBefore(wrapper, fileInput);
        wrapper.appendChild(dropZone);
        wrapper.appendChild(fileInput);

        // Hide the input field
        fileInput.style.display = 'none';

        // Handle drag-and-drop functionality
        dropZone.addEventListener('dragover', (event) => {
          event.preventDefault();
          dropZone.classList.add('drag-over');
        });

        dropZone.addEventListener('dragleave', () => {
          dropZone.classList.remove('drag-over');
        });

        dropZone.addEventListener('drop', (event) => {
          event.preventDefault();
          dropZone.classList.remove('drag-over');

          const files = event.dataTransfer.files;console.log(files)
          updateFileInput(fileInput, files);
        });

        // Open file dialog on click
        dropZone.querySelector('a').addEventListener('click', (event) => {
          event.preventDefault();
          fileInput.click();
        });

        // Function to update the file input when files are added
        function updateFileInput(fileInput, files) {
          if (!files) {
            return;
          }

          const dataTransfer = new DataTransfer();
          Array.from(files).forEach((file) => {
            dataTransfer.items.add(file);
          });
          fileInput.files = dataTransfer.files;
          fileInput.dispatchEvent(new Event('change'));
        }
      });
    },
  };
})(Drupal);
