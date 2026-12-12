<?php

use App\Http\Controllers\Admin\AdminAuditLogsController;
use App\Http\Controllers\Admin\AdminOutboundApiWidgetsController;
use App\Http\Controllers\Admin\ApiManagerController;
use App\Http\Controllers\Admin\AppointmentBookingsController;
use App\Http\Controllers\Admin\AppointmentBusyBlocksController;
use App\Http\Controllers\Admin\AppointmentSlotsController;
use App\Http\Controllers\Admin\AvailabilitySettingsController;
use App\Http\Controllers\Admin\ClientsController;
use App\Http\Controllers\Admin\CollaboratorsController;
use App\Http\Controllers\Admin\CollaboratorTeamsController;
use App\Http\Controllers\Admin\CompaniesController;
use App\Http\Controllers\Admin\ContactMessagesController;
use App\Http\Controllers\Admin\CvAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeclarationsController;
use App\Http\Controllers\Admin\DocNodesController;
use App\Http\Controllers\Admin\InvoicesController;
use App\Http\Controllers\Admin\MailTemplatesController;
use App\Http\Controllers\Admin\MembersController;
use App\Http\Controllers\Admin\ProjectInvitationsController;
use App\Http\Controllers\Admin\ProjectsController;
use App\Http\Controllers\Admin\QuesakoBuilderController;
use App\Http\Controllers\Admin\RealisationsAdminController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\SiteAppearanceController;
use App\Http\Controllers\Admin\StudentCourseQuizQuestionsController;
use App\Http\Controllers\Admin\StudentCourseQuizzesController;
use App\Http\Controllers\Admin\StudentCoursesController;
use App\Http\Controllers\Admin\StudentSubjectFilesController;
use App\Http\Controllers\Admin\StudentSubjectFoldersController;
use App\Http\Controllers\Admin\StudentSubjectsController;
use App\Http\Controllers\Admin\SupportTicketsController;
use App\Http\Controllers\Admin\SystemHealthController;
use App\Http\Controllers\AgendaController;
use App\Support\AdminZones;
use App\Support\PortalUrls;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('admin.dashboard');
Route::get('/recherche', SearchController::class)->middleware('throttle:60,1')->name('admin.search');
Route::get('/recherche/modal', [SearchController::class, 'modal'])->middleware('throttle:90,1')->name('admin.search.modal');

Route::permanentRedirect('/urssaf', '/finance/declarations/urssaf')->name('admin.urssaf.index');

$legacyPattern = implode('|', array_map(
    static fn (string $segment): string => preg_quote($segment, '/'),
    array_keys(AdminZones::legacyRedirects())
));

Route::get('{legacy}/{path?}', function (string $legacy, ?string $path = null) {
    $target = AdminZones::legacyRedirects()[$legacy] ?? null;
    if (! is_string($target)) {
        abort(404);
    }
    $to = '/'.$target.(($path !== null && $path !== '') ? '/'.$path : '');

    return redirect($to, 301);
})->where('legacy', $legacyPattern)->where('path', '.*');

Route::prefix('vitrine')->group(function (): void {
    Route::get('/', fn () => redirect()->route('admin.realisations.index'))->name('admin.zone.vitrine');

    Route::get('/realisations', [RealisationsAdminController::class, 'index'])->name('admin.realisations.index');
    Route::get('/realisations/create', [RealisationsAdminController::class, 'create'])->name('admin.realisations.create');
    Route::post('/realisations', [RealisationsAdminController::class, 'store'])->name('admin.realisations.store');
    Route::get('/realisations/{category}/{id}/edit', [RealisationsAdminController::class, 'edit'])->name('admin.realisations.edit');
    Route::put('/realisations/{category}/{id}', [RealisationsAdminController::class, 'update'])->name('admin.realisations.update');
    Route::delete('/realisations/{category}/{id}', [RealisationsAdminController::class, 'destroy'])->name('admin.realisations.destroy');
    Route::post('/realisations/reorder', [RealisationsAdminController::class, 'reorder'])->name('admin.realisations.reorder');

    Route::get('/quesako', [QuesakoBuilderController::class, 'edit'])->name('admin.quesako-builder.edit');
    Route::put('/quesako', [QuesakoBuilderController::class, 'update'])->name('admin.quesako-builder.update');
    Route::post('/quesako/preview', [QuesakoBuilderController::class, 'preview'])->name('admin.quesako-builder.preview');

    Route::get('/cv', [CvAdminController::class, 'index'])->name('admin.cv.index');
    Route::get('/cv/contact', [CvAdminController::class, 'editContact'])->name('admin.cv.contact');
    Route::post('/cv/contact', [CvAdminController::class, 'updateContact'])->name('admin.cv.contact.update');
    Route::get('/cv/experience', [CvAdminController::class, 'editExperience'])->name('admin.cv.experience');
    Route::post('/cv/experience', [CvAdminController::class, 'updateExperience'])->name('admin.cv.experience.update');
    Route::get('/cv/diplomes', [CvAdminController::class, 'editDiplomes'])->name('admin.cv.diplomes');
    Route::post('/cv/diplomes', [CvAdminController::class, 'updateDiplomes'])->name('admin.cv.diplomes.update');
    Route::get('/cv/competences', [CvAdminController::class, 'editCompetences'])->name('admin.cv.competences');
    Route::post('/cv/competences', [CvAdminController::class, 'updateCompetences'])->name('admin.cv.competences.update');
    Route::get('/cv/certifications', [CvAdminController::class, 'editCertifications'])->name('admin.cv.certifications');
    Route::post('/cv/certifications', [CvAdminController::class, 'updateCertifications'])->name('admin.cv.certifications.update');

    Route::get('/identite', [SiteAppearanceController::class, 'edit'])->name('admin.site-appearance.edit');
    Route::put('/identite', [SiteAppearanceController::class, 'update'])->name('admin.site-appearance.update');
    Route::post('/identite/reinitialiser-theme-mail', [SiteAppearanceController::class, 'resetMailTheme'])->name('admin.site-appearance.reset-mail-theme');

    Route::get('/messages', [ContactMessagesController::class, 'index'])->name('admin.contact-messages.index');
    Route::get('/messages/{contactMessage}', [ContactMessagesController::class, 'show'])->name('admin.contact-messages.show');
    Route::patch('/messages/{contactMessage}', [ContactMessagesController::class, 'update'])->name('admin.contact-messages.update');
    Route::delete('/messages/{contactMessage}', [ContactMessagesController::class, 'destroy'])->name('admin.contact-messages.destroy');
    Route::get('/messages/{contactMessage}/pieces-jointes/{attachment}/telecharger', [ContactMessagesController::class, 'downloadAttachment'])
        ->name('admin.contact-messages.attachments.download');
});

Route::prefix('cours')->group(function (): void {
    Route::get('/', [StudentCoursesController::class, 'index'])->name('admin.student-courses.index');
    Route::get('/student/{user}', [StudentCoursesController::class, 'student'])->name('admin.student-courses.student');
    Route::get('/student/{user}/create', [StudentCoursesController::class, 'create'])->name('admin.student-courses.create');
    Route::post('/student/{user}', [StudentCoursesController::class, 'store'])->name('admin.student-courses.store');
    Route::get('/student/{user}/course/{student_course}/edit', [StudentCoursesController::class, 'edit'])->name('admin.student-courses.edit');
    Route::put('/student/{user}/course/{student_course}', [StudentCoursesController::class, 'update'])->name('admin.student-courses.update');
    Route::delete('/student/{user}/course/{student_course}', [StudentCoursesController::class, 'destroy'])->name('admin.student-courses.destroy');

    Route::get('/student/{user}/course/{student_course}/quizzes', [StudentCourseQuizzesController::class, 'index'])->name('admin.student-course-quizzes.index');
    Route::get('/student/{user}/course/{student_course}/quizzes/create', [StudentCourseQuizzesController::class, 'create'])->name('admin.student-course-quizzes.create');
    Route::post('/student/{user}/course/{student_course}/quizzes', [StudentCourseQuizzesController::class, 'store'])->name('admin.student-course-quizzes.store');
    Route::get('/student/{user}/course/{student_course}/quizzes/{quiz}/edit', [StudentCourseQuizzesController::class, 'edit'])->name('admin.student-course-quizzes.edit');
    Route::put('/student/{user}/course/{student_course}/quizzes/{quiz}', [StudentCourseQuizzesController::class, 'update'])->name('admin.student-course-quizzes.update');
    Route::delete('/student/{user}/course/{student_course}/quizzes/{quiz}', [StudentCourseQuizzesController::class, 'destroy'])->name('admin.student-course-quizzes.destroy');
    Route::post('/student/{user}/course/{student_course}/quizzes/{quiz}/import-json', [StudentCourseQuizzesController::class, 'importJson'])->name('admin.student-course-quizzes.import-json');
    Route::post('/student/{user}/course/{student_course}/quizzes/{quiz}/questions', [StudentCourseQuizQuestionsController::class, 'store'])->name('admin.student-course-quiz-questions.store');
    Route::delete('/student/{user}/course/{student_course}/quizzes/{quiz}/questions/{question}', [StudentCourseQuizQuestionsController::class, 'destroy'])->name('admin.student-course-quiz-questions.destroy');

    Route::get('/matieres', [StudentSubjectsController::class, 'index'])->name('admin.student-subjects.index');
    Route::get('/matieres/student/{user}', [StudentSubjectsController::class, 'student'])->name('admin.student-subjects.student');
    Route::get('/matieres/student/{user}/create', [StudentSubjectsController::class, 'create'])->name('admin.student-subjects.create');
    Route::post('/matieres/student/{user}', [StudentSubjectsController::class, 'store'])->name('admin.student-subjects.store');
    Route::get('/matieres/student/{user}/subject/{student_subject}', [StudentSubjectsController::class, 'show'])->name('admin.student-subjects.show');
    Route::get('/matieres/student/{user}/subject/{student_subject}/edit', [StudentSubjectsController::class, 'edit'])->name('admin.student-subjects.edit');
    Route::put('/matieres/student/{user}/subject/{student_subject}', [StudentSubjectsController::class, 'update'])->name('admin.student-subjects.update');
    Route::delete('/matieres/student/{user}/subject/{student_subject}', [StudentSubjectsController::class, 'destroy'])->name('admin.student-subjects.destroy');

    Route::post('/matieres/student/{user}/subject/{student_subject}/folders', [StudentSubjectFoldersController::class, 'store'])->name('admin.student-subject-folders.store');
    Route::get('/matieres/student/{user}/subject/{student_subject}/folders/{folder}/edit', [StudentSubjectFoldersController::class, 'edit'])->name('admin.student-subject-folders.edit');
    Route::put('/matieres/student/{user}/subject/{student_subject}/folders/{folder}', [StudentSubjectFoldersController::class, 'update'])->name('admin.student-subject-folders.update');
    Route::delete('/matieres/student/{user}/subject/{student_subject}/folders/{folder}', [StudentSubjectFoldersController::class, 'destroy'])->name('admin.student-subject-folders.destroy');

    Route::post('/matieres/student/{user}/subject/{student_subject}/files', [StudentSubjectFilesController::class, 'store'])->name('admin.student-subject-files.store');
    Route::post('/matieres/student/{user}/subject/{student_subject}/files/markdown', [StudentSubjectFilesController::class, 'storeMarkdown'])->name('admin.student-subject-files.store-markdown');
    Route::post('/matieres/markdown/apercu-json', [StudentSubjectFilesController::class, 'previewMarkdownJson'])
        ->middleware('throttle:120,1')
        ->name('admin.student-subject-files.markdown.preview-json');
    Route::get('/matieres/student/{user}/subject/{student_subject}/folders/{folder}/markdown/nouveau', [StudentSubjectFilesController::class, 'createMarkdown'])->name('admin.student-subject-files.markdown.create');
    Route::get('/matieres/student/{user}/subject/{student_subject}/files/{file}/markdown/editer', [StudentSubjectFilesController::class, 'editMarkdown'])->name('admin.student-subject-files.markdown.edit');
    Route::put('/matieres/student/{user}/subject/{student_subject}/files/{file}/markdown', [StudentSubjectFilesController::class, 'updateMarkdown'])->name('admin.student-subject-files.markdown.update');
    Route::patch('/matieres/student/{user}/subject/{student_subject}/files/{file}/acces', [StudentSubjectFilesController::class, 'updateFileAccess'])->name('admin.student-subject-files.update-access');
    Route::get('/matieres/files/{file}/download', [StudentSubjectFilesController::class, 'download'])->name('admin.student-subject-files.download');
    Route::get('/matieres/files/{file}/apercu', [StudentSubjectFilesController::class, 'previewMarkdown'])->name('admin.student-subject-files.preview');
    Route::delete('/matieres/student/{user}/subject/{student_subject}/files/{file}', [StudentSubjectFilesController::class, 'destroy'])->name('admin.student-subject-files.destroy');
});

Route::prefix('clients')->group(function (): void {
    Route::get('/', [ClientsController::class, 'index'])->name('admin.clients.index');

    Route::get('/membres', [MembersController::class, 'index'])->name('admin.members.index');
    Route::get('/membres/create', [MembersController::class, 'create'])->name('admin.members.create');
    Route::post('/membres', [MembersController::class, 'store'])->name('admin.members.store');
    Route::post('/membres/{member}/archive', [MembersController::class, 'archive'])->name('admin.members.archive');
    Route::post('/membres/{member}/restore', [MembersController::class, 'restore'])->name('admin.members.restore');
    Route::delete('/membres/{member}/supprimer-definitif', [MembersController::class, 'forceDestroy'])->name('admin.members.force-destroy');
    Route::get('/membres/{member}', [MembersController::class, 'show'])->name('admin.members.show');
    Route::put('/membres/{member}', [MembersController::class, 'update'])->name('admin.members.update');
    Route::post('/membres/{member}/verify-email', [MembersController::class, 'verifyEmail'])->name('admin.members.verify-email');
    Route::post('/membres/{member}/roles', [MembersController::class, 'updateRoles'])->name('admin.members.roles');
    Route::post('/membres/{member}/collaborateur-acces', [MembersController::class, 'updateCollaboratorAccess'])->name('admin.members.collaborator-access');

    Route::get('/societes', [CompaniesController::class, 'index'])->name('admin.companies.index');
    Route::get('/societes/create', [CompaniesController::class, 'create'])->name('admin.companies.create');
    Route::post('/societes', [CompaniesController::class, 'store'])->name('admin.companies.store');
    Route::get('/societes/{company}', [CompaniesController::class, 'show'])->name('admin.companies.show');
    Route::get('/societes/{company}/edit', [CompaniesController::class, 'edit'])->name('admin.companies.edit');
    Route::put('/societes/{company}', [CompaniesController::class, 'update'])->name('admin.companies.update');
    Route::post('/societes/{company}/members', [CompaniesController::class, 'attachMember'])->name('admin.companies.members.attach');
    Route::patch('/societes/{company}/members/{user}', [CompaniesController::class, 'updateMemberAccess'])->name('admin.companies.members.update');
    Route::delete('/societes/{company}/members/{user}', [CompaniesController::class, 'detachMember'])->name('admin.companies.members.detach');
    Route::delete('/societes/{company}', [CompaniesController::class, 'destroy'])->name('admin.companies.destroy');

    Route::get('/tickets', [SupportTicketsController::class, 'index'])->name('admin.support-tickets.index');
    Route::get('/tickets/{ticket}', [SupportTicketsController::class, 'show'])->name('admin.support-tickets.show');
    Route::patch('/tickets/{ticket}', [SupportTicketsController::class, 'update'])->name('admin.support-tickets.update');
    Route::post('/tickets/{ticket}/verify-email', [SupportTicketsController::class, 'verifyMemberEmail'])->name('admin.support-tickets.verify-email');
});

Route::prefix('projets')->group(function (): void {
    Route::get('/', [ProjectsController::class, 'index'])->name('admin.projects.index');
    Route::get('/create', [ProjectsController::class, 'create'])->name('admin.projects.create');
    Route::post('/', [ProjectsController::class, 'store'])->name('admin.projects.store');

    Route::get('/invitations', [ProjectInvitationsController::class, 'index'])->name('admin.project-invitations.index');
    Route::post('/invitations/{project_invitation}/renvoyer', [ProjectInvitationsController::class, 'resend'])
        ->middleware('throttle:12,1')
        ->name('admin.project-invitations.resend');
    Route::delete('/invitations/{project_invitation}', [ProjectInvitationsController::class, 'destroy'])->name('admin.project-invitations.destroy');

    Route::get('/{project}/edit', [ProjectsController::class, 'edit'])->name('admin.projects.edit');
    Route::put('/{project}', [ProjectsController::class, 'update'])->name('admin.projects.update');
    Route::delete('/{project}', [ProjectsController::class, 'destroy'])->name('admin.projects.destroy');
    Route::post('/{project}/archiver', [ProjectsController::class, 'archive'])->name('admin.projects.archive');
    Route::post('/{project}/reactiver', [ProjectsController::class, 'unarchive'])->name('admin.projects.unarchive');
    Route::post('/{project}/membres', [ProjectsController::class, 'attachMember'])->name('admin.projects.members.attach');
    Route::put('/{project}/membres/{user}', [ProjectsController::class, 'updateMember'])->name('admin.projects.members.update');
    Route::delete('/{project}/membres/{user}', [ProjectsController::class, 'detachMember'])->name('admin.projects.members.detach');
    Route::post('/{project}/inviter-email', [ProjectsController::class, 'inviteByEmail'])
        ->middleware('throttle:15,1')
        ->name('admin.projects.invite-email');
    Route::post('/{project}/visio', [ProjectsController::class, 'createVisioRoom'])
        ->middleware('throttle:20,1')
        ->name('admin.projects.visio.store');
});

Route::prefix('agenda')->group(function (): void {
    Route::get('/', [AgendaController::class, 'manage'])->name('agenda.manage');
    Route::get('/demandes', [AppointmentBookingsController::class, 'index'])->name('admin.appointment-bookings.index');
    Route::patch('/demandes/{booking}', [AppointmentBookingsController::class, 'update'])->name('admin.appointment-bookings.update');
    Route::post('/creneaux', [AppointmentSlotsController::class, 'store'])->name('agenda.slots.store');
    Route::patch('/creneaux/{slot}', [AppointmentSlotsController::class, 'update'])->name('agenda.slots.update');
    Route::delete('/creneaux/{slot}', [AppointmentSlotsController::class, 'destroy'])->name('agenda.slots.destroy');
    Route::post('/occupations', [AppointmentBusyBlocksController::class, 'store'])->name('agenda.busy.store');
    Route::delete('/occupations/{block}', [AppointmentBusyBlocksController::class, 'destroy'])->name('agenda.busy.destroy');
    Route::patch('/disponibilite', [AvailabilitySettingsController::class, 'update'])->name('agenda.availability.update');
});

Route::prefix('equipe')->group(function (): void {
    Route::get('/', [CollaboratorsController::class, 'index'])->name('admin.collaborators.index');
    Route::get('/groupes', [CollaboratorTeamsController::class, 'index'])->name('admin.collaborator-teams.index');
    Route::get('/groupes/creer', [CollaboratorTeamsController::class, 'create'])->name('admin.collaborator-teams.create');
    Route::post('/groupes', [CollaboratorTeamsController::class, 'store'])->name('admin.collaborator-teams.store');
    Route::get('/groupes/{collaborator_team}/editer', [CollaboratorTeamsController::class, 'edit'])->name('admin.collaborator-teams.edit');
    Route::put('/groupes/{collaborator_team}', [CollaboratorTeamsController::class, 'update'])->name('admin.collaborator-teams.update');
    Route::delete('/groupes/{collaborator_team}', [CollaboratorTeamsController::class, 'destroy'])->name('admin.collaborator-teams.destroy');
    Route::post('/groupes/{collaborator_team}/membres', [CollaboratorTeamsController::class, 'storeMember'])->name('admin.collaborator-teams.members.store');
    Route::delete('/groupes/{collaborator_team}/membres/{user}', [CollaboratorTeamsController::class, 'destroyMember'])->name('admin.collaborator-teams.members.destroy');
    Route::patch('/groupes/{collaborator_team}/membres/{user}/gerant', [CollaboratorTeamsController::class, 'updateMemberManager'])->name('admin.collaborator-teams.members.manager');
});

Route::prefix('finance')->group(function (): void {
    Route::get('/declarations', [DeclarationsController::class, 'index'])->name('admin.declarations.index');
    Route::get('/declarations/urssaf', [DeclarationsController::class, 'urssaf'])->name('admin.declarations.urssaf');
    Route::get('/declarations/entreprise', [DeclarationsController::class, 'editBusiness'])->name('admin.declarations.business.edit');
    Route::put('/declarations/entreprise', [DeclarationsController::class, 'updateBusiness'])->name('admin.declarations.business.update');

    Route::get('/', [InvoicesController::class, 'index'])->name('admin.invoices.index');
    Route::get('/create', [InvoicesController::class, 'create'])->name('admin.invoices.create');
    Route::post('/', [InvoicesController::class, 'store'])->name('admin.invoices.store');
    Route::get('/{invoice}', [InvoicesController::class, 'show'])->name('admin.invoices.show');
    Route::get('/{invoice}/edit', [InvoicesController::class, 'edit'])->name('admin.invoices.edit');
    Route::put('/{invoice}', [InvoicesController::class, 'update'])->name('admin.invoices.update');
    Route::delete('/{invoice}', [InvoicesController::class, 'destroy'])->name('admin.invoices.destroy');
});

Route::get('/prospection', function () {
    return view('admin.prospection.index', [
        'prospectsUrl' => PortalUrls::prospectsUrl(),
    ]);
})->name('admin.prospection.index');

Route::prefix('systeme')->group(function (): void {
    Route::get('/', fn () => redirect()->route('admin.system-health'))->name('admin.zone.systeme');

    Route::get('/journal', [AdminAuditLogsController::class, 'index'])->name('admin.audit-logs.index');
    Route::get('/sante', SystemHealthController::class)->name('admin.system-health');

    Route::get('/api', [ApiManagerController::class, 'index'])->name('admin.api-manager.index');

    Route::get('/api-sortantes', [AdminOutboundApiWidgetsController::class, 'index'])->name('admin.outbound-api-widgets.index');
    Route::get('/api-sortantes/creer', [AdminOutboundApiWidgetsController::class, 'create'])->name('admin.outbound-api-widgets.create');
    Route::post('/api-sortantes', [AdminOutboundApiWidgetsController::class, 'store'])->name('admin.outbound-api-widgets.store');
    Route::get('/api-sortantes/{outbound_api_widget}/editer', [AdminOutboundApiWidgetsController::class, 'edit'])->name('admin.outbound-api-widgets.edit');
    Route::put('/api-sortantes/{outbound_api_widget}', [AdminOutboundApiWidgetsController::class, 'update'])->name('admin.outbound-api-widgets.update');
    Route::delete('/api-sortantes/{outbound_api_widget}', [AdminOutboundApiWidgetsController::class, 'destroy'])->name('admin.outbound-api-widgets.destroy');
    Route::post('/api-sortantes/{outbound_api_widget}/test', [AdminOutboundApiWidgetsController::class, 'test'])->name('admin.outbound-api-widgets.test');

    Route::get('/documentation', [DocNodesController::class, 'index'])->name('admin.doc-nodes.index');
    Route::get('/documentation/creer', [DocNodesController::class, 'create'])->name('admin.doc-nodes.create');
    Route::post('/documentation', [DocNodesController::class, 'store'])->name('admin.doc-nodes.store');
    Route::get('/documentation/{docNode}/modifier', [DocNodesController::class, 'edit'])->name('admin.doc-nodes.edit');
    Route::put('/documentation/{docNode}', [DocNodesController::class, 'update'])->name('admin.doc-nodes.update');
    Route::delete('/documentation/{docNode}', [DocNodesController::class, 'destroy'])->name('admin.doc-nodes.destroy');

    Route::get('/mails', [MailTemplatesController::class, 'index'])->name('admin.mail-templates.index');
    Route::get('/mails/{key}', [MailTemplatesController::class, 'edit'])->name('admin.mail-templates.edit');
    Route::put('/mails/{key}', [MailTemplatesController::class, 'update'])->name('admin.mail-templates.update');
    Route::post('/mails/{key}/preview', [MailTemplatesController::class, 'preview'])->name('admin.mail-templates.preview');
});
