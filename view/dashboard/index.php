<?php include_once("view/found.php"); ?> <!-- load the condition -->
<?php if (Session::get('logIn') == true):?>
<?php include_once("view/sidebar.php"); ?>
<div class="container-fluid">
 <div class="container mt-4">
  <div class="row justify-content-center">
    <!-- Single column layout: maxes out at 500px on desktop -->
    <div class="col-12" style="max-width: 500px;"> 
      
      <!-- Modern Form Card Wrapper -->
      <div class="card shadow-sm border-0 mb-4 bg-white rounded-3" style="margin-top:50px;">
        <div class="card-body p-4">
          
          <h5 class="card-title fw-bold mb-4 text-dark text-center">Manage Task</h5>

          <!-- 1. Modern Text Input -->
          <div class="form-floating mb-4">
            <input type="text" class="form-control border-2 bg-light bg-opacity-50" placeholder="Task Name" id="taskName_input" required>
            <label for="floatingInput" class="text-secondary fw-medium">Task Name</label>
          </div>

          <!-- 2. Status Radio Group Label -->
          <label class="form-label fw-bold small text-uppercase tracking-wider text-secondary mb-3">Task Status</label>

          <!-- Option 1: Not Yet Started -->
          <div class="form-check p-3 mb-2 border border-2 rounded-3 bg-light d-flex align-items-center">
            <input class="form-check-input m-0 me-3 border-2" type="radio" name="taskStatusGroup" id="statusNotStarted" value="0" checked>
            <label class="form-check-label flex-grow-1" for="statusNotStarted">
              <span class="d-block fw-semibold text-dark">Not Yet Started</span>
              <span class="d-block text-muted small">Task is ready but work has not begun.</span>
            </label>
          </div>

          <!-- Option 2: In Progress -->
          <div class="form-check p-3 mb-2 border border-2 rounded-3 bg-light d-flex align-items-center">
            <input class="form-check-input m-0 me-3 border-2" type="radio" name="taskStatusGroup" id="statusInProgress" value="1">
            <label class="form-check-label flex-grow-1" for="statusInProgress">
              <span class="d-block fw-semibold text-dark">In Progress</span>
              <span class="d-block text-muted small">Work is actively being performed.</span>
            </label>
          </div>

          <!-- Option 3: Completed -->
          <div class="form-check p-3 mb-4 border border-2 rounded-3 bg-light d-flex align-items-center">
            <input class="form-check-input m-0 me-3 border-2" type="radio" name="taskStatusGroup" id="statusCompleted" value="2">
            <label class="form-check-label flex-grow-1" for="statusCompleted">
              <span class="d-block fw-semibold text-dark">Completed</span>
              <span class="d-block text-muted small">All task requirements are finished.</span>
            </label>
          </div>

          <!-- 3. Modern Save Button -->
          <button type="button" class="btn btn-primary w-100 py-2.5 fw-bold rounded-3 shadow-sm transition-all" id="taskNew_btn">
            Save Task
          </button>

        </div>
      </div>

      <!-- 4. Task Table Section -->
      <div class="d-flex justify-content-between align-items-center mb-3 px-1">
        <h6 class="fw-bold m-0 text-dark">Active Tasks</h6>
        <span class="badge bg-dark rounded-pill px-2.5 py-1.5 small">2 Total</span>
      </div>

      <!-- Table Wrapper for Responsiveness -->
      <div class="table-responsive border border-0 shadow-sm rounded-3">
        <table class="table table-hover align-middle m-0 bg-white">
          <thead class="table-light border-bottom border-2">
            <tr>
              <th scope="col" class="small fw-bold text-secondary ps-3 py-3">Task Details</th>
              <th scope="col" class="small fw-bold text-secondary text-end pe-3 py-3">Actions</th>
            </tr>
          </thead>
          <tbody>
            <!-- Row 1 -->
            <tr>
              <td class="ps-3 py-3">
                <span class="d-block fw-semibold text-dark mb-1">Update profile settings</span>
                <span class="badge bg-warning bg-opacity-20 text-warning-emphasis border border-warning border-opacity-50 small rounded-pill px-2.5 py-1">In Progress</span>
              </td>
              <td class="text-end text-nowrap pe-3 py-3">
                <button type="button" class="btn btn-sm btn-light border fw-medium me-1" title="Edit">Edit</button>
                <button type="button" class="btn btn-sm btn-outline-danger fw-medium" title="Delete">Delete</button>
              </td>
            </tr>
            <!-- Row 2 -->
            <tr>
              <td class="ps-3 py-3">
                <span class="d-block fw-semibold text-dark mb-1">Review deployment logs</span>
                <span class="badge bg-success bg-opacity-20 text-success-emphasis border border-success border-opacity-50 small rounded-pill px-2.5 py-1">Completed</span>
              </td>
              <td class="text-end text-nowrap pe-3 py-3">
                <button type="button" class="btn btn-sm btn-light border fw-medium me-1" title="Edit">Edit</button>
                <button type="button" class="btn btn-sm btn-outline-danger fw-medium" title="Delete">Delete</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>



</div>


<?php endif; ?>	

<script src="view/dashboard/js/default.js"></script>
