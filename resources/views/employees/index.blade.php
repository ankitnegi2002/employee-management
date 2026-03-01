<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management</title>
    <style>
        :root {
            --bg: #f2f5ef;
            --surface: #ffffff;
            --surface-muted: #f8faf6;
            --text: #1e2a21;
            --text-muted: #647467;
            --line: #dce4d8;
            --accent: #0f766e;
            --accent-soft: #d5f3ef;
            --danger: #b42318;
            --success: #166534;
            --shadow: 0 14px 40px rgba(19, 45, 33, 0.10);
            --radius-lg: 22px;
            --radius-md: 14px;
            --radius-sm: 10px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "roboto", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 15% 15%, #e4f4d7 0%, transparent 32%),
                radial-gradient(circle at 85% 10%, #cdece8 0%, transparent 30%),
                linear-gradient(180deg, #f9fbf7 0%, #eef4eb 100%);
            min-height: 100vh;
        }

        .shell {
            max-width: 1160px;
            margin: 0 auto;
            padding: 40px 20px 60px;
        }

        .hero {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            padding: 28px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }

        .hero h1 {
            margin: 0;
            font-size: clamp(1.5rem, 3vw, 2.1rem);
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        .hero p {
            margin: 8px 0 0;
            color: var(--text-muted);
            font-size: 0.98rem;
        }

        .toolbar {
            margin-top: 18px;
            display: inline-flex;
            background: var(--surface-muted);
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 4px;
            gap: 4px;
        }

        .tab-btn {
            border: 0;
            border-radius: 999px;
            padding: 10px 16px;
            background: transparent;
            color: var(--text-muted);
            font-weight: 700;
            cursor: pointer;
        }

        .tab-btn.active {
            background: var(--accent);
            color: #fff;
            box-shadow: 0 8px 18px rgba(15, 118, 110, 0.28);
        }

        .alert {
            border-radius: var(--radius-md);
            border: 1px solid;
            padding: 12px 14px;
            margin-bottom: 14px;
            font-weight: 600;
        }

        .alert-success {
            border-color: #bae6c2;
            background: #ecfdf3;
            color: var(--success);
        }

        .alert-danger {
            border-color: #f7c1bc;
            background: #fff0ef;
            color: var(--danger);
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 24px;
            animation: reveal .25s ease;
        }

        @keyframes reveal {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .panel h2 {
            margin: 0 0 18px;
            font-size: 1.2rem;
            letter-spacing: -0.01em;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .field {
            display: grid;
            gap: 6px;
        }

        .field.clickable {
            cursor: pointer;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 0.84rem;
            font-weight: 700;
            color: #344138;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #cdd8c9;
            border-radius: var(--radius-sm);
            padding: 10px 12px;
            font: inherit;
            color: var(--text);
            background: #fff;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #1d8a80;
            outline: 2px solid rgba(29, 138, 128, 0.22);
            outline-offset: 1px;
        }

        .input-error {
            border-color: #d92d20 !important;
            background: #fff8f7 !important;
        }

        .field-error {
            min-height: 16px;
            color: #d92d20;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .submit-btn {
            border: 0;
            border-radius: 999px;
            padding: 11px 20px;
            background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
            color: #fff;
            font-weight: 800;
            cursor: pointer;
        }

        .table-wrap {
            overflow-x: auto;
            border-radius: var(--radius-md);
            border: 1px solid var(--line);
        }

        .list-controls {
            margin-bottom: 16px;
            padding: 14px;
            border: 1px solid var(--line);
            border-radius: var(--radius-md);
            background: #f7fbf7;
        }

        .list-controls-form {
            display: grid;
            grid-template-columns: 1.5fr repeat(4, minmax(0, 1fr)) auto;
            gap: 10px;
            align-items: center;
        }

        .list-controls-actions {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .filter-btn {
            border: 1px solid transparent;
            border-radius: 999px;
            height: 38px;
            padding: 0 16px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
        }

        .filter-btn.apply {
            background: var(--accent);
            color: #fff;
            box-shadow: 0 8px 14px rgba(15, 118, 110, 0.22);
        }

        .filter-btn.clear {
            border-color: var(--line);
            background: #fff;
            color: var(--text-muted);
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid var(--line);
            background: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            transition: .15s ease;
        }

        .icon-btn svg {
            width: 18px;
            height: 18px;
            stroke-width: 2.1;
        }

        .icon-btn.edit {
            color: #166534;
            border-color: #b7ddc0;
            background: #f3fff5;
        }

        .icon-btn.delete {
            color: #b42318;
            border-color: #f2b8b5;
            background: #fff5f4;
        }

        .icon-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
            background: #fff;
        }

        th,
        td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #e8efe6;
            vertical-align: middle;
        }

        th {
            background: #f2f7f1;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #556555;
            font-weight: 800;
        }

        tbody tr:hover {
            background: #f8fbf7;
        }

        .chip {
            display: inline-block;
            background: var(--accent-soft);
            color: #0a615a;
            font-weight: 700;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 0.78rem;
        }

        .empty {
            text-align: center;
            padding: 28px 10px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .pagination {
            margin-top: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pagination-info {
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 600;
        }

        .pagination-nav {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .page-link {
            border: 1px solid var(--line);
            background: #fff;
            color: #3d4e41;
            text-decoration: none;
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            transition: .15s ease;
        }

        .page-link:hover {
            border-color: #1e8a81;
            color: #1e8a81;
            transform: translateY(-1px);
        }

        .page-link.active {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
            box-shadow: 0 8px 14px rgba(15, 118, 110, 0.22);
        }

        .page-link.disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        .page-link.wide {
            padding: 0 14px;
            min-width: auto;
        }

        .date-picker-wrap {
            position: relative;
        }

        .date-display {
            padding-right: 42px;
            cursor: pointer;
            background: #fff;
        }

        .date-overlay-picker {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        @media (max-width: 860px) {
            .pagination {
                flex-direction: column;
                align-items: flex-start;
            }

            .list-controls-form {
                grid-template-columns: 1fr;
            }

            .list-controls-actions {
                justify-content: flex-start;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="shell">
        <section class="hero">
            <h1>Employee Management</h1>
            <div class="toolbar">
                <button id="formTab" class="tab-btn" type="button" onclick="showForm()">Add Employee</button>
                <button id="listTab" class="tab-btn active" type="button" onclick="showList()">Employee List</button>
            </div>
        </section>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <section id="employeeForm" class="panel" style="display:none;">
            <h2>{{ $editingEmployee ? 'Edit Employee' : 'Add Employee' }}</h2>
            <form id="employeeFormElement" method="POST" action="{{ $editingEmployee ? route('employees.update', $editingEmployee) : route('employees.store') }}" novalidate>
                @csrf
                @if($editingEmployee)
                    @method('PUT')
                @endif
                <div class="form-grid">
                    <div class="field">
                        <label for="full_name">Full Name</label>
                        <input id="full_name" type="text" name="full_name" value="{{ old('full_name', $editingEmployee?->full_name) }}" required pattern="[A-Za-z\s]+" title="Only letters and spaces are allowed">
                        <small id="error_full_name" class="field-error"></small>
                    </div>

                    <div class="field">
                        <label for="employee_code">Employee Code</label>
                        <input id="employee_code" type="text" name="employee_code" value="{{ old('employee_code', $editingEmployee?->employee_code) }}" required>
                        <small id="error_employee_code" class="field-error"></small>
                    </div>

                    <div class="field">
                        <label for="department_name">Department</label>
                        <select id="department_name" name="department_name" required>
                            <option value="">Select Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}" {{ old('department_name', $editingEmployee?->department_name) == $dept ? 'selected' : '' }}>
                                    {{ $dept }}
                                </option>
                            @endforeach
                        </select>
                        <small id="error_department_name" class="field-error"></small>
                    </div>

                    <div class="field">
                        <label for="manager_name">Manager</label>
                        <select id="manager_name" name="manager_name" required>
                            <option value="">Select Manager</option>
                            @foreach($managers as $manager)
                                <option value="{{ $manager }}" {{ old('manager_name', $editingEmployee?->manager_name) == $manager ? 'selected' : '' }}>
                                    {{ $manager }}
                                </option>
                            @endforeach
                        </select>
                        <small id="error_manager_name" class="field-error"></small>
                    </div>

                    <div class="field clickable" onclick="openDatePicker()">
                        <label for="joining_date_display">Joining Date</label>
                        <div class="date-picker-wrap">
                            <input id="joining_date_display" class="date-display" type="text" placeholder="dd/mm/yyyy" value="{{ old('joining_date', $editingEmployee?->joining_date) ? \Carbon\Carbon::parse(old('joining_date', $editingEmployee?->joining_date))->format('d/m/Y') : '' }}" readonly required>
                            <input id="joining_date_picker" class="date-overlay-picker" type="date" value="{{ old('joining_date', $editingEmployee?->joining_date) }}">
                            <input id="joining_date" type="hidden" name="joining_date" value="{{ old('joining_date', $editingEmployee?->joining_date) }}">
                        </div>
                        <small id="error_joining_date" class="field-error"></small>
                    </div>

                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $editingEmployee?->email) }}" required>
                        <small id="error_email" class="field-error"></small>
                    </div>

                    <div class="field">
                        <label for="phone">Phone</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', $editingEmployee?->phone) }}" inputmode="numeric" pattern="\d{10}" minlength="10" maxlength="10" required>
                        <small id="error_phone" class="field-error"></small>
                    </div>

                    <div class="field full">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="3" required>{{ old('address', $editingEmployee?->address) }}</textarea>
                        <small id="error_address" class="field-error"></small>
                    </div>
                </div>

                <div style="margin-top: 16px;">
                    <button type="submit" class="submit-btn">{{ $editingEmployee ? 'Update Employee' : 'Save Employee' }}</button>
                </div>
            </form>
        </section>

        <section id="employeeList" class="panel">
            <h2>Employee List</h2>
            <div class="list-controls">
                <form method="GET" action="{{ route('employees.index') }}" class="list-controls-form">
                    <input type="text" name="search" placeholder="Search by name" value="{{ $filters['search'] ?? '' }}">

                    <select name="department">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}" {{ ($filters['department'] ?? '') === $dept ? 'selected' : '' }}>
                                {{ $dept }}
                            </option>
                        @endforeach
                    </select>

                    <select name="manager">
                        <option value="">All Managers</option>
                        @foreach($managers as $manager)
                            <option value="{{ $manager }}" {{ ($filters['manager'] ?? '') === $manager ? 'selected' : '' }}>
                                {{ $manager }}
                            </option>
                        @endforeach
                    </select>

                    <input type="date" name="joined_from" value="{{ $filters['joined_from'] ?? '' }}">
                    <input type="date" name="joined_to" value="{{ $filters['joined_to'] ?? '' }}">

                    <div class="list-controls-actions">
                        <button type="submit" class="filter-btn apply">Apply</button>
                        <a href="{{ route('employees.index') }}" class="filter-btn clear">Reset</a>
                    </div>
                </form>
            </div>

            @if($employees->count() > 0)
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Code</th>
                                <th>Department</th>
                                <th>Manager</th>
                                <th>Joining Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employees as $emp)
                                <tr>
                                    <td>{{ $emp->full_name }}</td>
                                    <td>{{ $emp->employee_code }}</td>
                                    <td>{{ $emp->department_name }}</td>
                                    <td>{{ $emp->manager_name ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($emp->joining_date)->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="actions">
                                            <a href="{{ route('employees.index', array_merge(request()->query(), ['edit' => $emp->id])) }}" class="icon-btn edit" title="Edit" aria-label="Edit employee">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 20h4l10-10a2.1 2.1 0 0 0-3-3L5 17v3z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6.5l4 4"/>
                                                </svg>
                                            </a>
                                            <form method="POST" action="{{ route('employees.destroy', $emp) }}" onsubmit="return confirm('Delete this employee?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="icon-btn delete" title="Delete" aria-label="Delete employee">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 6V4h8v2"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l1 14h10l1-14"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 11v6M14 11v6"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty">No employees found. Add your first employee from the form tab.</div>
            @endif

            @if($employees->hasPages())
                <div class="pagination">
                    <div class="pagination-info">
                        Showing {{ $employees->firstItem() }}-{{ $employees->lastItem() }} of {{ $employees->total() }}
                    </div>
                    <nav class="pagination-nav" aria-label="Employee pagination">
                        <a class="page-link wide {{ $employees->onFirstPage() ? 'disabled' : '' }}"
                           href="{{ $employees->onFirstPage() ? '#' : $employees->previousPageUrl() }}">
                            Prev
                        </a>

                        @foreach($employees->getUrlRange(max(1, $employees->currentPage() - 2), min($employees->lastPage(), $employees->currentPage() + 2)) as $page => $url)
                            <a class="page-link {{ $page === $employees->currentPage() ? 'active' : '' }}" href="{{ $url }}">
                                {{ $page }}
                            </a>
                        @endforeach

                        <a class="page-link wide {{ $employees->hasMorePages() ? '' : 'disabled' }}"
                           href="{{ $employees->hasMorePages() ? $employees->nextPageUrl() : '#' }}">
                            Next
                        </a>
                    </nav>
                </div>
            @endif
        </section>
    </div>

    <script>
        const formSection = document.getElementById('employeeForm');
        const listSection = document.getElementById('employeeList');
        const formTab = document.getElementById('formTab');
        const listTab = document.getElementById('listTab');
        const datePicker = document.getElementById('joining_date_picker');
        const dateDisplay = document.getElementById('joining_date_display');
        const joiningDateHidden = document.getElementById('joining_date');
        const fullNameInput = document.getElementById('full_name');
        const employeeCodeInput = document.getElementById('employee_code');
        const departmentInput = document.getElementById('department_name');
        const managerInput = document.getElementById('manager_name');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const addressInput = document.getElementById('address');
        const employeeFormElement = document.getElementById('employeeFormElement');

        function formatDateToDDMMYYYY(isoDate) {
            if (!isoDate) return '';
            const [year, month, day] = isoDate.split('-');
            return `${day}/${month}/${year}`;
        }

        function openDatePicker() {
            if (typeof datePicker.showPicker === 'function') {
                datePicker.showPicker();
            } else {
                datePicker.focus();
            }
        }

        function showForm() {
            formSection.style.display = 'block';
            listSection.style.display = 'none';
            formTab.classList.add('active');
            listTab.classList.remove('active');
        }

        function showList() {
            formSection.style.display = 'none';
            listSection.style.display = 'block';
            formTab.classList.remove('active');
            listTab.classList.add('active');
        }

        function toTitleCase(value) {
            return value
                .toLowerCase()
                .replace(/\s+/g, ' ')
                .trimStart()
                .replace(/\b[a-z]/g, function (char) { return char.toUpperCase(); });
        }

        function setError(fieldId, message) {
            const field = document.getElementById(fieldId);
            const error = document.getElementById(`error_${fieldId}`);
            if (!field || !error) return;
            field.classList.add('input-error');
            error.textContent = message;
        }

        function clearError(fieldId) {
            const field = document.getElementById(fieldId);
            const error = document.getElementById(`error_${fieldId}`);
            if (!field || !error) return;
            field.classList.remove('input-error');
            error.textContent = '';
        }

        function validateFullName() {
            const value = fullNameInput.value.trim();
            if (!value) {
                setError('full_name', 'Full name is required.');
                return false;
            }
            if (!/^[A-Za-z\s]+$/.test(value)) {
                setError('full_name', 'Use letters and spaces only.');
                return false;
            }
            clearError('full_name');
            return true;
        }

        function validateEmployeeCode() {
            const value = employeeCodeInput.value.trim();
            if (!value) {
                setError('employee_code', 'Employee code is required.');
                return false;
            }
            clearError('employee_code');
            return true;
        }

        function validateDepartment() {
            if (!departmentInput.value) {
                setError('department_name', 'Please select a department.');
                return false;
            }
            clearError('department_name');
            return true;
        }

        function validateManager() {
            if (!managerInput.value) {
                setError('manager_name', 'Please select a manager.');
                return false;
            }
            clearError('manager_name');
            return true;
        }

        function validateJoiningDate() {
            if (!joiningDateHidden.value) {
                setError('joining_date', 'Joining date is required.');
                return false;
            }
            clearError('joining_date');
            return true;
        }

        function validateEmail() {
            const value = emailInput.value.trim();
            if (!value) {
                setError('email', 'Email is required.');
                return false;
            }
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                setError('email', 'Enter a valid email address.');
                return false;
            }
            clearError('email');
            return true;
        }

        function validatePhone() {
            const value = phoneInput.value.trim();
            if (!value) {
                setError('phone', 'Phone number is required.');
                return false;
            }
            if (!/^\d{10}$/.test(value)) {
                setError('phone', 'Phone number must be exactly 10 digits.');
                return false;
            }
            clearError('phone');
            return true;
        }

        function validateAddress() {
            const value = addressInput.value.trim();
            if (!value) {
                setError('address', 'Address is required.');
                return false;
            }
            clearError('address');
            return true;
        }

        function validateForm() {
            const checks = [
                validateFullName(),
                validateEmployeeCode(),
                validateDepartment(),
                validateManager(),
                validateJoiningDate(),
                validateEmail(),
                validatePhone(),
                validateAddress(),
            ];
            return checks.every(Boolean);
        }

        datePicker.addEventListener('change', function () {
            joiningDateHidden.value = this.value;
            dateDisplay.value = formatDateToDDMMYYYY(this.value);
            validateJoiningDate();
        });

        fullNameInput.addEventListener('input', function () {
            this.value = this.value.replace(/[^A-Za-z\s]/g, '');
            this.value = toTitleCase(this.value);
            validateFullName();
        });

        phoneInput.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
            validatePhone();
        });

        employeeCodeInput.addEventListener('input', validateEmployeeCode);
        departmentInput.addEventListener('change', validateDepartment);
        managerInput.addEventListener('change', validateManager);
        emailInput.addEventListener('input', validateEmail);
        addressInput.addEventListener('input', validateAddress);

        employeeFormElement.addEventListener('submit', function (event) {
            if (!validateForm()) {
                event.preventDefault();
                showForm();
            }
        });

        @if ($errors->any() || $editingEmployee)
            showForm();
        @endif
    </script>
</body>
</html>
