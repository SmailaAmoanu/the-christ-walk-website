document.addEventListener('DOMContentLoaded', () => {
  if (typeof ClassicEditor === 'undefined') return;

  const editors = [];

  const toolbarFor = (mode) => {
    if (mode === 'basic') {
      return ['heading', '|', 'bold', 'italic', 'link', '|', 'bulletedList', 'numberedList', '|', 'undo', 'redo'];
    }
    return ['heading', '|', 'bold', 'italic', 'link', 'blockQuote', '|', 'bulletedList', 'numberedList', '|', 'undo', 'redo'];
  };

  document.querySelectorAll('textarea[data-rich-editor]').forEach((textarea) => {
    const mode = textarea.dataset.richEditor || 'full';

    ClassicEditor.create(textarea, {
      toolbar: toolbarFor(mode),
      heading: {
        options: [
          { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
          { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
          { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
          { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' }
        ]
      }
    }).then((editor) => {
      const sync = () => {
        textarea.value = editor.getData();
      };

      sync();
      editor.model.document.on('change:data', sync);
      editors.push({ textarea, editor, sync });
    }).catch((error) => {
      console.error(error);
    });
  });

  document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('submit', () => {
      editors.forEach(({ sync }) => sync());
    });
  });
});
