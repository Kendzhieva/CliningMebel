// JavaScript для функциональности админ-панели
document.addEventListener('DOMContentLoaded', function () {
    // Открытие модального окна для редактирования
    const editButtons = document.querySelectorAll('.edit-btn, .add-btn');
    const modal = document.getElementById('editModal');
    const closeBtn = document.querySelector('.close');
    const modalTitle = document.getElementById('modalTitle');
    const modalBody = document.getElementById('modalBody');

    editButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            const overlay = this.closest('.admin-overlay');
            const editText = this.closest('.admin-edit-text');

            if (overlay) {
                const type = overlay.dataset.type;
                const id = overlay.dataset.id;
                const section = overlay.dataset.section;
                const field = overlay.dataset.field;

                if (type) {
                    // Редактирование преимущества или проекта
                    openEditModal(type, id);
                } else if (section && field) {
                    // Редактирование изображения
                    openImageModal(section, field);
                }
            } else if (editText) {
                const section = editText.dataset.section;
                openTextModal(section);
            } else if (this.classList.contains('add-btn')) {
                const type = this.dataset.type;
                openAddModal(type);
            }
        });
    });

    // Закрытие модального окна
    closeBtn.addEventListener('click', function () {
        modal.style.display = 'none';
    });

    window.addEventListener('click', function (e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

    // Обработка удаления
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function () {
            const type = this.dataset.type;
            const id = this.dataset.id;

            if (confirm('Вы уверены, что хотите удалить этот элемент?')) {
                deleteItem(type, id);
            }
        });
    });

    // Функции для работы с модальными окнами
    function openEditModal(type, id) {
        // Загрузка данных через AJAX
        fetch(`admin/get-${type}.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                modalTitle.textContent = `Редактирование ${type === 'advantage' ? 'преимущества' : 'проекта'}`;

                let formHTML = `
                    <form id="editForm" data-type="${type}" data-id="${id}">
                        <div class="form-group">
                            <label for="title">Заголовок</label>
                            <input type="text" id="title" name="title" value="${data.title}" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Описание</label>
                            <textarea id="description" name="description" required>${data.description}</textarea>
                        </div>
                `;

                if (type === 'project') {
                    formHTML += `
                        <div class="form-group">
                            <label for="image">Изображение</label>
                            <input type="file" id="image" name="image" accept="image/*">
                            <img src="${data.image}" style="max-width: 100px; margin-top: 10px;">
                        </div>
                    `;
                } else {
                    formHTML += `
                        <div class="form-group">
                            <label for="icon">Иконка (SVG код)</label>
                            <textarea id="icon" name="icon" required>${data.icon}</textarea>
                        </div>
                    `;
                }

                formHTML += `
                        <div class="form-actions">
                            <button type="submit">Сохранить</button>
                        </div>
                    </form>
                `;

                modalBody.innerHTML = formHTML;
                modal.style.display = 'block';

                // Обработка отправки формы
                document.getElementById('editForm').addEventListener('submit', function (e) {
                    e.preventDefault();
                    saveItem(type, id, new FormData(this));
                });
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }

    function openAddModal(type) {
        modalTitle.textContent = `Добавление ${type === 'advantage' ? 'преимущества' : 'проекта'}`;

        let formHTML = `
            <form id="addForm" data-type="${type}">
                <div class="form-group">
                    <label for="title">Заголовок</label>
                    <input type="text" id="title" name="title" required>
                </div>
                <div class="form-group">
                    <label for="description">Описание</label>
                    <textarea id="description" name="description" required></textarea>
                </div>
        `;

        if (type === 'project') {
            formHTML += `
                <div class="form-group">
                    <label for="image">Изображение</label>
                    <input type="file" id="image" name="image" accept="image/*" required>
                </div>
            `;
        } else {
            formHTML += `
                <div class="form-group">
                    <label for="icon">Иконка (SVG код)</label>
                    <textarea id="icon" name="icon" required></textarea>
                </div>
            `;
        }

        formHTML += `
                <div class="form-actions">
                    <button type="submit">Добавить</button>
                </div>
            </form>
        `;

        modalBody.innerHTML = formHTML;
        modal.style.display = 'block';

        // Обработка отправки формы
        document.getElementById('addForm').addEventListener('submit', function (e) {
            e.preventDefault();
            addItem(type, new FormData(this));
        });
    }

    function openImageModal(section, field) {
        modalTitle.textContent = 'Изменение изображения';

        modalBody.innerHTML = `
            <form id="imageForm" data-section="${section}" data-field="${field}">
                <div class="form-group">
                    <label for="image">Выберите новое изображение</label>
                    <input type="file" id="image" name="image" accept="image/*" required>
                </div>
                <div class="form-actions">
                    <button type="submit">Загрузить</button>
                </div>
            </form>
        `;

        modal.style.display = 'block';

        document.getElementById('imageForm').addEventListener('submit', function (e) {
            e.preventDefault();
            uploadImage(section, field, new FormData(this));
        });
    }

    function openTextModal(section) {
        modalTitle.textContent = 'Редактирование текста';

        // Загрузка текущих данных
        fetch('admin/get-content.php')
            .then(response => response.json())
            .then(data => {
                let formHTML = '';

                if (section === 'services') {
                    formHTML = `
                        <form id="textForm" data-section="${section}">
                            <div class="form-group">
                                <label for="intro">Вводный текст</label>
                                <textarea id="intro" name="intro" required>${data.services_intro}</textarea>
                            </div>
                            <div class="form-group">
                                <label>Список услуг (каждая услуга с новой строки)</label>
                                <textarea id="services" name="services" required>${data.services_list.join('\n')}</textarea>
                            </div>
                            <div class="form-actions">
                                <button type="submit">Сохранить</button>
                            </div>
                        </form>
                    `;
                } else if (section === 'contacts') {
                    formHTML = `
                        <form id="textForm" data-section="${section}">
                            <div class="form-group">
                                <label for="collaboration_text">Текст сотрудничества</label>
                                <textarea id="collaboration_text" name="collaboration_text" required>${data.collaboration_text}</textarea>
                            </div>
                            <div class="form-group">
                                <label>Контакты (каждый контакт с новой строки)</label>
                                <textarea id="contacts" name="contacts" required>${data.contacts.join('\n')}</textarea>
                            </div>
                            <div class="form-actions">
                                <button type="submit">Сохранить</button>
                            </div>
                        </form>
                    `;
                } else if (section === 'slogan') {
                    formHTML = `
                        <form id="textForm" data-section="${section}">
                            <div class="form-group">
                                <label for="slogan_text">Текст слогана</label>
                                <textarea id="slogan_text" name="slogan_text" required>${data.slogan_text}</textarea>
                            </div>
                            <div class="form-actions">
                                <button type="submit">Сохранить</button>
                            </div>
                        </form>
                    `;
                }

                modalBody.innerHTML = formHTML;
                modal.style.display = 'block';

                document.getElementById('textForm').addEventListener('submit', function (e) {
                    e.preventDefault();
                    saveText(section, new FormData(this));
                });
            });
    }

    // Функции для AJAX-запросов
    function saveItem(type, id, formData) {
        formData.append('id', id);

        fetch(`admin/save-${type}.php`, {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Изменения сохранены!');
                    modal.style.display = 'none';
                    location.reload();
                } else {
                    alert('Ошибка: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Произошла ошибка при сохранении');
            });
    }

    function addItem(type, formData) {
        fetch(`admin/add-${type}.php`, {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Элемент добавлен!');
                    modal.style.display = 'none';
                    location.reload();
                } else {
                    alert('Ошибка: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Произошла ошибка при добавлении');
            });
    }

    function deleteItem(type, id) {
        fetch(`admin/delete-${type}.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: id })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Элемент удален!');
                    location.reload();
                } else {
                    alert('Ошибка: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Произошла ошибка при удалении');
            });
    }

    function uploadImage(section, field, formData) {
        formData.append('section', section);
        formData.append('field', field);

        fetch('admin/upload-image.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Изображение обновлено!');
                    modal.style.display = 'none';
                    location.reload();
                } else {
                    alert('Ошибка: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Произошла ошибка при загрузке изображения');
            });
    }

    function saveText(section, formData) {
        formData.append('section', section);

        fetch('admin/save-text.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Текст сохранен!');
                    modal.style.display = 'none';
                    location.reload();
                } else {
                    alert('Ошибка: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Произошла ошибка при сохранении текста');
            });
    }
});