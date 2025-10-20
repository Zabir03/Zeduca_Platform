// js/main.js

document.addEventListener('DOMContentLoaded', () => {
    
    // --- HEADER/NAV LOGIC ---
    const userMenuButton = document.getElementById('user-menu-button');
    const userMenu = document.getElementById('user-menu');
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    if (userMenuButton && userMenu) {
        userMenuButton.addEventListener('click', (event) => {
            event.stopPropagation();
            userMenu.classList.toggle('hidden');
        });
    }

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', (event) => {
            event.stopPropagation();
            mobileMenu.classList.toggle('hidden');
        });
    }

    document.addEventListener('click', (event) => {
        if (userMenu && !userMenu.classList.contains('hidden') && !userMenuButton.contains(event.target)) {
            userMenu.classList.add('hidden');
        }
        if (mobileMenu && !mobileMenu.classList.contains('hidden') && !mobileMenuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
            mobileMenu.classList.add('hidden');
        }
    });

    // --- 1. GET DOM ELEMENTS ---
    const todoInput = document.getElementById('todo-input');
    const addTodoBtn = document.getElementById('add-todo-btn');
    const todoList = document.getElementById('todo-list');
    const todoEmptyState = document.getElementById('todo-empty-state');
    const welcomeMessageElement = document.getElementById('welcome-corner-message');

    // --- 2. SIMULATE USER DATA ---
    const mockUserData = {
        isLoggedIn: true,
        username: 'Alex',
    };

    // --- 3. WELCOME MESSAGE LOGIC ---
    const showWelcomeMessage = (username) => {
        // Only show message if the user is logged in and the element exists
        if (!mockUserData.isLoggedIn || !welcomeMessageElement) return;

        // Set the inner HTML of the placeholder in the top corner
        welcomeMessageElement.innerHTML = `👋 Hello, <strong>${username}</strong>`;
    };

    // --- 4. TO-DO LIST LOGIC (with Local Storage) ---
    // Load tasks from Local Storage or initialize an empty array
    let todos = JSON.parse(localStorage.getItem('todos')) || [];

    const saveTodos = () => {
        localStorage.setItem('todos', JSON.stringify(todos));
    };

    const renderTodos = () => {
        todoList.innerHTML = ''; // Clear the list before re-rendering
        
        if (todos.length === 0) {
            // If no todos, show the empty state message
            if(todoEmptyState) todoEmptyState.style.display = 'block';
        } else {
            // If there are todos, hide the empty state message
            if(todoEmptyState) todoEmptyState.style.display = 'none';

            todos.forEach((task, index) => {
                const todoItem = document.createElement('div');
                todoItem.className = 'bg-slate-800/60 p-3 rounded-lg flex items-center justify-between transition-all duration-300';
                todoItem.dataset.index = index;

                // Add styling for completed tasks
                if (task.completed) {
                    todoItem.classList.add('opacity-50');
                }

                todoItem.innerHTML = `
                    <div class="flex items-center flex-grow">
                        <input type="checkbox" ${task.completed ? 'checked' : ''} class="todo-checkbox form-checkbox h-5 w-5 bg-slate-700 border-slate-600 text-teal-500 focus:ring-teal-500 rounded mr-4 cursor-pointer">
                        <span class="flex-grow cursor-pointer ${task.completed ? 'line-through text-gray-500' : 'text-gray-200'}">${task.text}</span>
                    </div>
                    <button class="delete-todo-btn ml-4 text-gray-500 hover:text-red-500 transition-colors">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                `;
                todoList.appendChild(todoItem);
            });
        }
    };

    const addTodo = () => {
        const taskText = todoInput.value.trim();
        if (taskText) {
            todos.push({ text: taskText, completed: false });
            saveTodos();
            renderTodos();
            todoInput.value = '';
            todoInput.focus();
        }
    };

    // Use a single event handler on the parent list for efficiency
    const handleTodoListClick = (e) => {
        const target = e.target;
        const todoItem = target.closest('div[data-index]'); // Find the closest item with a data-index
        if (!todoItem) return;

        const index = parseInt(todoItem.dataset.index, 10);

        // Check if the checkbox or text was clicked to toggle completion
        if (target.matches('.todo-checkbox') || target.matches('span')) {
            todos[index].completed = !todos[index].completed;
            saveTodos();
            renderTodos();
        } 
        // Check if the delete button (or its icon) was clicked
        else if (target.closest('.delete-todo-btn')) {
            // Add a temporary style for a smooth exit animation
            todoItem.style.transform = 'translateX(100%)';
            todoItem.style.opacity = '0';
            
            setTimeout(() => {
                todos.splice(index, 1);
                saveTodos();
                renderTodos();
            }, 300); // Wait for the animation before re-rendering
        }
    };
    
    // --- 5. ATTACH EVENT LISTENERS ---
    addTodoBtn.addEventListener('click', addTodo);
    todoInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            addTodo();
        }
    });
    todoList.addEventListener('click', handleTodoListClick);

    // --- 6. INITIALIZE THE PAGE ---
    showWelcomeMessage(mockUserData.username);
    renderTodos();
});