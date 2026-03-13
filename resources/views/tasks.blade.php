@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
    <section class="w-full">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Tasks Board</h2>
                <p class="text-gray-500 mt-1">Manage and track your tasks</p>
            </div>
            <button onclick="openTaskModal()" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-lg hover:from-blue-600 hover:to-blue-700 transition shadow-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Task
            </button>
        </div>

        <!-- Kanban Board -->
        <div class="grid grid-cols-3 gap-6">
            <!-- New Column -->
            <div class="bg-gray-50 rounded-xl p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-gray-700 flex items-center gap-2">
                        <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
                        New
                    </h3>
                    <span id="newCount" class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">0</span>
                </div>
                <div id="newTasks" class="space-y-3 min-h-[200px]">
                    <!-- New tasks will be loaded here -->
                </div>
            </div>

            <!-- In Progress Column -->
            <div class="bg-gray-50 rounded-xl p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-gray-700 flex items-center gap-2">
                        <span class="w-3 h-3 bg-yellow-500 rounded-full"></span>
                        In Progress
                    </h3>
                    <span id="inProgressCount" class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">0</span>
                </div>
                <div id="inProgressTasks" class="space-y-3 min-h-[200px]">
                    <!-- In progress tasks will be loaded here -->
                </div>
            </div>

            <!-- Completed Column -->
            <div class="bg-gray-50 rounded-xl p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-gray-700 flex items-center gap-2">
                        <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                        Completed
                    </h3>
                    <span id="completedCount" class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">0</span>
                </div>
                <div id="completedTasks" class="space-y-3 min-h-[200px]">
                    <!-- Completed tasks will be loaded here -->
                </div>
            </div>
        </div>
    </section>

    <!-- Add/Edit Task Modal -->
    <div id="taskModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl p-5 w-full max-w-md mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 id="modalTitle" class="text-2xl font-bold text-gray-800">Add Task</h3>
                <button onclick="closeTaskModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <form id="taskForm" onsubmit="handleTaskSubmit(event)">
                <input type="hidden" id="taskId">
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Task Name</label>
                    <input type="text" id="taskName" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter task name" required>
                </div>
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Details</label>
                    <textarea id="taskDetails" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none" placeholder="Add task details..."></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <select id="taskStatus" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="new">New</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Due Date</label>
                        <input type="date" id="taskDueDate" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeTaskModal()" class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-500 text-white font-medium hover:bg-blue-600 transition shadow-sm">Save Task</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-md mx-4">
            <div class="flex items-center justify-center w-12 h-12 rounded-full bg-red-100 mx-auto mb-4">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-center text-gray-800 mb-2">Delete Task</h3>
            <p class="text-gray-600 text-center mb-6">Are you sure you want to delete this task? This action cannot be undone.</p>
            <input type="hidden" id="deleteTaskId">
            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition">Cancel</button>
                <button onclick="confirmDelete()" class="flex-1 px-4 py-2.5 rounded-lg bg-red-500 text-white font-medium hover:bg-red-600 transition shadow-sm">Delete</button>
            </div>
        </div>
    </div>

    <script>
        const API_URL = '/api/tasks';

        // Load all tasks on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadTasks();
        });

        // Fetch and display all tasks
        async function loadTasks() {
            try {
                const response = await fetch(API_URL);
                const tasks = await response.json();
                displayTasks(tasks);
            } catch (error) {
                console.error('Error loading tasks:', error);
                alert('Failed to load tasks');
            }
        }

        // Display tasks in Kanban columns
        function displayTasks(tasks) {
            const newTasks = tasks.filter(t => t.status === 'new');
            const inProgressTasks = tasks.filter(t => t.status === 'in_progress');
            const completedTasks = tasks.filter(t => t.status === 'completed');

            // Update counts
            document.getElementById('newCount').textContent = newTasks.length;
            document.getElementById('inProgressCount').textContent = inProgressTasks.length;
            document.getElementById('completedCount').textContent = completedTasks.length;

            // Render tasks in each column
            document.getElementById('newTasks').innerHTML = renderTaskCards(newTasks, 'new');
            document.getElementById('inProgressTasks').innerHTML = renderTaskCards(inProgressTasks, 'in_progress');
            document.getElementById('completedTasks').innerHTML = renderTaskCards(completedTasks, 'completed');
        }

        // Render task cards
        function renderTaskCards(tasks, status) {
            if (tasks.length === 0) {
                return '<p class="text-gray-400 text-sm text-center py-8">No tasks</p>';
            }

            return tasks.map(task => `
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="font-semibold text-gray-800 text-sm">${task.name}</h4>
                        <span class="text-xs text-gray-500">#${task.id}</span>
                    </div>
                    <p class="text-xs text-gray-600 mb-3">${task.details || 'No details'}</p>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-gray-500">
                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            ${formatDate(task.due_date)}
                        </span>
                    </div>
                    <div class="flex gap-2 mt-3 pt-3 border-t border-gray-100">
                        <button onclick="editTask(${task.id})" class="flex-1 text-xs bg-blue-50 text-blue-600 py-1.5 rounded hover:bg-blue-100 transition">
                            Edit
                        </button>
                        <button onclick="openDeleteModal(${task.id})" class="flex-1 text-xs bg-red-50 text-red-600 py-1.5 rounded hover:bg-red-100 transition">
                            Delete
                        </button>
                    </div>
                </div>
            `).join('');
        }

        // Format date to readable format
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
        }

        // Open modal for adding new task
        function openTaskModal() {
            document.getElementById('taskModal').classList.remove('hidden');
            document.getElementById('modalTitle').textContent = 'Add Task';
            document.getElementById('taskForm').reset();
            document.getElementById('taskId').value = '';
            document.getElementById('taskStatus').value = 'new';
        }

        // Open modal for editing existing task
        async function editTask(id) {
            try {
                const response = await fetch(`${API_URL}/${id}`);
                const task = await response.json();
                
                document.getElementById('taskModal').classList.remove('hidden');
                document.getElementById('modalTitle').textContent = 'Edit Task';
                document.getElementById('taskId').value = task.id;
                document.getElementById('taskName').value = task.name;
                document.getElementById('taskDetails').value = task.details || '';
                document.getElementById('taskStatus').value = task.status;
                document.getElementById('taskDueDate').value = task.due_date;
            } catch (error) {
                console.error('Error loading task:', error);
                alert('Failed to load task details');
            }
        }

        // Close task modal
        function closeTaskModal() {
            document.getElementById('taskModal').classList.add('hidden');
            document.getElementById('taskForm').reset();
        }

        // Handle form submission (Create or Update)
        async function handleTaskSubmit(event) {
            event.preventDefault();
            
            const id = document.getElementById('taskId').value;
            const taskData = {
                name: document.getElementById('taskName').value,
                details: document.getElementById('taskDetails').value,
                status: document.getElementById('taskStatus').value,
                due_date: document.getElementById('taskDueDate').value
            };

            try {
                let response;
                if (id) {
                    // Update existing task
                    response = await fetch(`${API_URL}/${id}`, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(taskData)
                    });
                } else {
                    // Create new task
                    response = await fetch(API_URL, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(taskData)
                    });
                }

                if (response.ok) {
                    closeTaskModal();
                    loadTasks();
                    alert(id ? 'Task updated successfully!' : 'Task created successfully!');
                } else {
                    const error = await response.json();
                    alert('Error: ' + (error.message || 'Failed to save task'));
                }
            } catch (error) {
                console.error('Error saving task:', error);
                alert('Failed to save task');
            }
        }

        // Open delete confirmation modal
        function openDeleteModal(id) {
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteTaskId').value = id;
        }

        // Close delete modal
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Confirm and delete task
        async function confirmDelete() {
            const id = document.getElementById('deleteTaskId').value;
            
            try {
                const response = await fetch(`${API_URL}/${id}`, {
                    method: 'DELETE'
                });

                if (response.ok) {
                    closeDeleteModal();
                    loadTasks();
                    alert('Task deleted successfully!');
                } else {
                    alert('Failed to delete task');
                }
            } catch (error) {
                console.error('Error deleting task:', error);
                alert('Failed to delete task');
            }
        }
    </script>
@endsection
