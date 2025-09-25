<div id="confirmationModal" class="fixed inset-0 modal-overlay flex items-center justify-center z-50 hidden">
    <div class="bg-gray-800 rounded-lg shadow-xl p-6 w-full max-w-sm mx-auto">
        <h3 class="text-lg font-semibold text-gray-100 mb-4" id="modalTitle">Confirm Action</h3>
        <p class="text-gray-300 mb-6" id="modalMessage">Are you sure you want to proceed with this action?</p>
        <div class="flex justify-end space-x-3">
            <button type="button" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded" onclick="hideConfirmationModal()">Cancel</button>
            <button type="button" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" id="confirmButton">Confirm</button>
        </div>
    </div>
</div>
