
@extends('layouts.main')
@section('content')
    <header>
        <h1><i class="fas fa-project-diagram icon"></i> Создание проекта</h1>
        <p class="subtitle">Заполните форму для создания нового проекта</p>
    </header>
    
    <div class="success-message" id="successMessage">
        <i class="fas fa-check-circle"></i>
        <div>Проект успешно создан! Вы будете перенаправлены на страницу проекта через несколько секунд.</div>
    </div>
    
    <div class="form-container">
        <h2 class="form-title">Основная информация</h2>
        
        <form id="projectForm" action="{{ route('project.store') }}" method="post">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label for="projectName" class="required">Название проекта</label>
                    <input type="text" id="projectName" name="name" placeholder="Введите название проекта" required>
                    <div class="validation-message" id="nameValidation">Название проекта должно содержать не менее 3 символов</div>
                </div>
                
                <div class="form-group">
                    <label for="client" class="required">Клиент</label>
                    <select id="client" name="customer_id" required>
                        <option value="">Выберите клиента</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </select>
                    <div class="validation-message" id="clientValidation">Пожалуйста, выберите клиента</div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="executors" class="required">Исполнители</label>
                    <select id="executors" name="performer_id" multiple>
                        @foreach ($performers as $performer)
                            <option value="{{ $performer->id }}">{{ $performer->name }}</option>
                        @endforeach
                    </select>
                    <div class="counter" id="executorCounter">Выбрано: 0</div>
                    <div class="validation-message" id="executorsValidation">Пожалуйста, выберите хотя бы одного исполнителя</div>
                    <div class="selected-executors" id="selectedExecutors">
                        <!-- Сюда будут добавляться выбранные исполнители -->
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="budget" class="required">Бюджет проекта</label>
                    <div class="budget-input">
                        <input type="number" id="budget" name="budget" min="0" step="1" placeholder="Введите сумму бюджета" required>
                        <span>₽</span>
                    </div>
                    <div class="validation-message" id="budgetValidation">Бюджет должен быть не менее 10 000 ₽</div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Дополнительная информация</label>
                <textarea id="description" placeholder="Опишите детали проекта, цели, требования и т.д."></textarea>
            </div>
            
            <div class="form-footer">
                <button type="button" class="btn btn-secondary" id="resetBtn">
                    <i class="fas fa-redo icon"></i> Очистить форму
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus-circle icon"></i> Создать проект
                </button>
            </div>
        </form>
    </div>
 @endsection       


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('projectForm');
        const successMessage = document.getElementById('successMessage');
        const executorsSelect = document.getElementById('executors');
        const selectedExecutorsContainer = document.getElementById('selectedExecutors');
        const executorCounter = document.getElementById('executorCounter');
        
        // Обновление счетчика выбранных исполнителей
        function updateExecutorCounter() {
            const selectedCount = executorsSelect.selectedOptions.length;
            executorCounter.textContent = `Выбрано: ${selectedCount}`;
            
            // Очищаем контейнер с тегами
            selectedExecutorsContainer.innerHTML = '';
            
            // Добавляем теги для выбранных исполнителей
            Array.from(executorsSelect.selectedOptions).forEach(option => {
                const tag = document.createElement('div');
                tag.className = 'executor-tag';
                tag.innerHTML = `${option.text} <i class="fas fa-times" data-value="${option.value}"></i>`;
                selectedExecutorsContainer.appendChild(tag);
            });
            
            // Добавляем обработчики для кнопок удаления
            document.querySelectorAll('.executor-tag i').forEach(icon => {
                icon.addEventListener('click', function() {
                    const valueToRemove = this.getAttribute('data-value');
                    const optionToRemove = executorsSelect.querySelector(`option[value="${valueToRemove}"]`);
                    optionToRemove.selected = false;
                    updateExecutorCounter();
                });
            });
        }
        
        // Инициализация счетчика
        updateExecutorCounter();
        
        // Обновление счетчика при изменении выбора
        executorsSelect.addEventListener('change', updateExecutorCounter);
        
        // Валидация формы
        function validateForm() {
            let isValid = true;
            
            // Валидация названия проекта
            const projectName = document.getElementById('projectName').value.trim();
            const nameValidation = document.getElementById('nameValidation');
            if (projectName.length < 3) {
                nameValidation.style.display = 'block';
                isValid = false;
            } else {
                nameValidation.style.display = 'none';
            }
            
            // Валидация клиента
            const client = document.getElementById('client').value;
            const clientValidation = document.getElementById('clientValidation');
            if (!client) {
                clientValidation.style.display = 'block';
                isValid = false;
            } else {
                clientValidation.style.display = 'none';
            }
            
            // Валидация исполнителей
            const executorsValidation = document.getElementById('executorsValidation');
            if (executorsSelect.selectedOptions.length === 0) {
                executorsValidation.style.display = 'block';
                isValid = false;
            } else {
                executorsValidation.style.display = 'none';
            }
            
            // Валидация бюджета
            // const budget = parseInt(document.getElementById('budget').value);
            // const budgetValidation = document.getElementById('budgetValidation');
            // if (isNaN(budget) || budget < 10000) {
            //     budgetValidation.style.display = 'block';
            //     isValid = false;
            // } else {
            //     budgetValidation.style.display = 'none';
            // }
            
            return isValid;
        }
        
        // Обработка сброса формы
        document.getElementById('resetBtn').addEventListener('click', function() {
            form.reset();
            updateExecutorCounter();
            
            // Скрываем сообщения об ошибках
            document.querySelectorAll('.validation-message').forEach(msg => {
                msg.style.display = 'none';
            });
            
            // Скрываем сообщение об успехе, если оно отображается
            successMessage.style.display = 'none';
        });
        
        // Добавление нового клиента при выборе "Другой клиент"
        document.getElementById('client').addEventListener('change', function() {
            if (this.value === 'other') {
                const clientName = prompt('Введите название нового клиента:');
                if (clientName) {
                    // В реальном приложении здесь был бы запрос к серверу для добавления клиента
                    const newOption = document.createElement('option');
                    newOption.value = `new_${Date.now()}`;
                    newOption.textContent = clientName;
                    newOption.selected = true;
                    
                    // Заменяем опцию "Другой клиент" на нового клиента
                    const otherOption = this.querySelector('option[value="other"]');
                    this.insertBefore(newOption, otherOption);
                } else {
                    this.value = '';
                }
            }
        });
        
        // Форматирование бюджета при вводе
        // document.getElementById('budget').addEventListener('blur', function() {
        //     if (this.value) {
        //         const formattedValue = parseInt(this.value).toLocaleString('ru-RU');
        //         this.value = formattedValue.replace(/,/g, ' ');
        //     }
        // });
        
        // Убираем форматирование при фокусе
        // document.getElementById('budget').addEventListener('focus', function() {
        //     if (this.value) {
        //         this.value = this.value.replace(/\s/g, '');
        //     }
        // });
    });
</script>
