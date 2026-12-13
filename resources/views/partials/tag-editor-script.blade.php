<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-tag-editor]').forEach(function (editor) {
        const tagInput = editor.querySelector('[data-tag-input]');
        const addTagButton = editor.querySelector('[data-add-tag]');
        const tagList = editor.querySelector('[data-tag-list]');
        const tagInputs = editor.querySelector('[data-tag-hidden-inputs]');
        const feedback = editor.querySelector('[data-tag-feedback]');

        if (!tagInput || !addTagButton || !tagList || !tagInputs || !feedback) {
            return;
        }

        const selectedTags = [];
        const existingTags = new Set();

        tagInputs.querySelectorAll('input[name="tags[]"]').forEach(function (input) {
            const normalizedTag = input.value.trim().replace(/\s+/g, ' ');
            const comparisonTag = normalizedTag.toLocaleLowerCase('id-ID');

            if (normalizedTag !== '' && !existingTags.has(comparisonTag)) {
                existingTags.add(comparisonTag);
                selectedTags.push(normalizedTag);
            }
        });

        function showFeedback(message) {
            feedback.textContent = message;
            feedback.hidden = message === '';
        }

        function renderTags() {
            tagList.replaceChildren();
            tagInputs.replaceChildren();

            if (selectedTags.length === 0 && editor.dataset.emptyMessage !== '') {
                const emptyMessage = document.createElement('span');
                emptyMessage.className = 'tag-empty';
                emptyMessage.textContent = editor.dataset.emptyMessage;
                tagList.appendChild(emptyMessage);
            }

            selectedTags.forEach(function (tag, index) {
                const tagElement = document.createElement('span');
                tagElement.className = 'tag-item';

                const tagText = document.createElement('span');
                tagText.textContent = tag;

                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className = 'tag-remove';
                removeButton.textContent = '×';
                removeButton.setAttribute('aria-label', editor.dataset.removeLabel + ' ' + tag);
                removeButton.addEventListener('click', function () {
                    selectedTags.splice(index, 1);
                    showFeedback('');
                    renderTags();
                });

                tagElement.append(tagText, removeButton);
                tagList.appendChild(tagElement);

                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'tags[]';
                hiddenInput.value = tag;
                tagInputs.appendChild(hiddenInput);
            });
        }

        function addTag() {
            const value = tagInput.value.trim().replace(/\s+/g, ' ');

            if (value === '') {
                showFeedback(editor.dataset.requiredMessage);
                tagInput.focus();
                return;
            }

            if (value.length > 100) {
                showFeedback(editor.dataset.tooLongMessage);
                tagInput.focus();
                return;
            }

            const comparisonTag = value.toLocaleLowerCase('id-ID');
            const duplicate = selectedTags.some(function (tag) {
                return tag.toLocaleLowerCase('id-ID') === comparisonTag;
            });

            if (duplicate) {
                showFeedback(editor.dataset.duplicateMessage);
                tagInput.focus();
                return;
            }

            selectedTags.push(value);
            tagInput.value = '';
            showFeedback('');
            renderTags();
            tagInput.focus();
        }

        addTagButton.addEventListener('click', addTag);
        tagInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                addTag();
            }
        });

        renderTags();
    });
});
</script>
