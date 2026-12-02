<div id="upgrade-modal" class="hidden fixed inset-0 z-50 bg-gray-900 bg-opacity-75 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg p-6 w-4/5 sm:w-1/2 md:w-1/3">
        <h3 class="text-xl font-bold mb-4">Upgrade Your Plan</h3>
        <p class="text-sm text-gray-700 mb-6">Your current plan limits ad postings. Select an offer below to increase your ads.</p>
        <div id="upgrade-options" class="space-y-4">Loading...</div>
        <div class="mt-6 flex justify-end">
            <button id="cancel-upgrade" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Cancel</button>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const upgradeModal = document.getElementById('upgrade-modal');
    const upgradeOptions = document.getElementById('upgrade-options');
    const cancelUpgrade = document.getElementById('cancel-upgrade');

    cancelUpgrade.addEventListener('click', () => {
        upgradeModal.classList.add('hidden');
    });

    async function showUpgradeModalIfSuccessful() {
        try {
            const response = await fetch('/api/plans', {
                headers: {'Accept': 'application/json'},
            });
            const {plans, user_CurrentPlan}=response.json; response;
         }
Upgrades options