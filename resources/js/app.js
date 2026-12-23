import Alpine from 'alpinejs';
import './page-chrome';
import { rebuildProvinceSelectOptions } from './location-province-select';
import taskManagement from './task-management';
import cfmManagement from './cfm-management';
import profileTableFilter from './profile-table-filter';
import orgChartBoard from './org-chart-board';
import downlineHierarchyTable from './downline-hierarchy-table';
import profilePhotoUpload from './profile-photo-upload';
import prospectActivitiesModal from './prospect-activities-modal';
import pipelineStageProspectsModal from './pipeline-stage-prospects-modal';
import genealogyTreePan from './genealogy-tree-pan';
import dashboardStats from './dashboard-stats';
import prospectKanbanBoard from './prospect-kanban-board';
import globalSearch from './global-search';
import notificationPush from './notification-push';
import { initSidebarNavigation, refreshSidebarNavigation } from './sidebar-navigation';
import { applyTopbarProfilePhoto, bindMenuDestinationLinks, closeMobileSidebar, syncTopbar } from './shell-navigation';

window.rebuildProvinceSelectOptions = rebuildProvinceSelectOptions;
window.prospectActivitiesModal = prospectActivitiesModal;
window.pipelineStageProspectsModal = pipelineStageProspectsModal;

// Register Alpine data on Livewire's Alpine instance (started by @livewireScripts).
document.addEventListener('alpine:init', () => {
    window.Alpine.store('appShell', {
        sidebarOpen: false,
        sidebarCollapsed: false,
        isDesktop: window.matchMedia('(min-width: 1024px)').matches,
        init() {
            window.addEventListener('resize', () => {
                this.isDesktop = window.matchMedia('(min-width: 1024px)').matches;

                if (this.isDesktop) {
                    this.sidebarOpen = false;
                }
            });
        },
    });
    window.Alpine.data('taskManagement', taskManagement);
    window.Alpine.data('cfmManagement', cfmManagement);
    window.Alpine.data('profileTableFilter', profileTableFilter);
    window.Alpine.data('orgChartBoard', orgChartBoard);
    window.Alpine.data('downlineHierarchyTable', downlineHierarchyTable);
    window.Alpine.data('profilePhotoUpload', profilePhotoUpload);
    window.Alpine.data('prospectActivitiesModal', prospectActivitiesModal);
    window.Alpine.data('pipelineStageProspectsModal', pipelineStageProspectsModal);
    window.Alpine.data('genealogyTreePan', genealogyTreePan);
    window.Alpine.data('dashboardStats', dashboardStats);
    window.Alpine.data('prospectKanbanBoard', prospectKanbanBoard);
    window.Alpine.data('globalSearch', () => globalSearch(window.__efgSearchSuggestUrl ?? '/search/suggest'));
    window.Alpine.data('notificationPush', notificationPush);
});

document.addEventListener('DOMContentLoaded', () => {
    initSidebarNavigation();
    syncTopbar();
    bindMenuDestinationLinks();
});
document.addEventListener('livewire:navigate', closeMobileSidebar);
document.addEventListener('livewire:navigated', () => {
    refreshSidebarNavigation();
    syncTopbar();
});
const onProfilePhotoUpdated = (event) => {
    const detail = Array.isArray(event.detail) ? event.detail[0] : event.detail;
    applyTopbarProfilePhoto(detail?.url ?? null);
};
window.addEventListener('profile-photo-updated', onProfilePhotoUpdated);
document.addEventListener('profile-photo-updated', onProfilePhotoUpdated);

// Guest/auth pages load Vite but not @livewireScripts, so Alpine never booted there.
if (document.querySelector('script[src*="livewire"]') === null) {
    window.Alpine = Alpine;
    Alpine.start();
}
