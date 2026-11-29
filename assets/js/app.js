// JobConnect - AngularJS app
// One module, several controllers - one per page. All API calls go
// through the small `Api` service so the base URL lives in one place.

var app = angular.module('jobConnectApp', []);

// ---- API base ----
app.constant('API_BASE', 'http://localhost/jobconnect/api');

// ---- Shared session service: every controller can ask "who is logged in?" ----
app.service('SessionService', function ($http, API_BASE) {
    var self = this;
    self.current = null;

    self.refresh = function () {
        return $http.get(API_BASE + '/session.php').then(function (res) {
            self.current = res.data.logged_in ? res.data : null;
            return self.current;
        });
    };

    self.logout = function () {
        return $http.post(API_BASE + '/logout.php', {}).then(function () {
            self.current = null;
        });
    };
});

// ---- Navbar controller: shown on every page ----
app.controller('NavController', function ($scope, SessionService) {
    $scope.session = SessionService;
    SessionService.refresh();

    $scope.logout = function () {
        SessionService.logout().then(function () {
            window.location.href = 'index.html';
        });
    };
});

// ---- Home / job listing page ----
// Also owns the "view & apply" modal state, so there is exactly ONE modal
// in the DOM (shared across all job cards) instead of one modal per card,
// which would create duplicate ids and break Bootstrap's data-bs-target.
app.controller('JobListController', function ($scope, $http, API_BASE) {
    $scope.jobs = [];
    $scope.filters = { keyword: '', skill: '', branch: '' };
    $scope.loading = true;
    $scope.detail = null;
    $scope.applyMessage = null;
    $scope.applyError = null;

    $scope.search = function () {
        $scope.loading = true;
        $http.get(API_BASE + '/jobs.php', { params: $scope.filters }).then(function (res) {
            $scope.jobs = res.data.jobs;
            $scope.loading = false;
        }, function () {
            $scope.loading = false;
            $scope.error = 'Could not load job listings. Is the API reachable?';
        });
    };

    $scope.openJob = function (job) {
        $scope.detail = job;
        $scope.applyMessage = null;
        $scope.applyError = null;
    };

    $scope.apply = function () {
        $scope.applyMessage = null;
        $scope.applyError = null;
        $http.post(API_BASE + '/apply.php', { job_id: $scope.detail._id }).then(function (res) {
            $scope.applyMessage = res.data.message;
        }, function (res) {
            $scope.applyError = (res.data && res.data.error) || 'Could not apply';
        });
    };

    $scope.search(); // initial load
});

// ---- Registration page ----
app.controller('RegisterController', function ($scope, $http, API_BASE) {
    $scope.form = { role: 'student' };
    $scope.message = null;
    $scope.error = null;

    $scope.submit = function () {
        $scope.message = null;
        $scope.error = null;
        $http.post(API_BASE + '/register.php', $scope.form).then(function (res) {
            $scope.message = res.data.message;
            $scope.form = { role: 'student' };
        }, function (res) {
            $scope.error = (res.data && res.data.error) || 'Registration failed';
        });
    };
});

// ---- Login page ----
app.controller('LoginController', function ($scope, $http, API_BASE, SessionService) {
    $scope.form = {};
    $scope.error = null;

    $scope.submit = function () {
        $scope.error = null;
        $http.post(API_BASE + '/login.php', $scope.form).then(function (res) {
            SessionService.refresh().then(function () {
                if (res.data.user.role === 'recruiter') {
                    window.location.href = 'dashboard.html';
                } else {
                    window.location.href = 'my-applications.html';
                }
            });
        }, function (res) {
            $scope.error = (res.data && res.data.error) || 'Login failed';
        });
    };
});

// ---- Post-a-job page (recruiter) ----
app.controller('PostJobController', function ($scope, $http, API_BASE) {
    $scope.form = { type: 'internship' };
    $scope.skillsInput = '';
    $scope.branchesInput = '';
    $scope.roundsInput = '';
    $scope.message = null;
    $scope.error = null;

    $scope.submit = function () {
        $scope.message = null;
        $scope.error = null;

        var payload = angular.copy($scope.form);
        payload.skills = $scope.skillsInput ? $scope.skillsInput.split(',').map(function (s) { return s.trim(); }) : [];
        payload.eligible_branches = $scope.branchesInput ? $scope.branchesInput.split(',').map(function (s) { return s.trim(); }) : [];
        payload.rounds = $scope.roundsInput ? $scope.roundsInput.split(',').map(function (s) { return s.trim(); }) : [];

        $http.post(API_BASE + '/jobs.php', payload).then(function (res) {
            $scope.message = res.data.message;
            $scope.form = { type: 'internship' };
            $scope.skillsInput = '';
            $scope.branchesInput = '';
            $scope.roundsInput = '';
        }, function (res) {
            $scope.error = (res.data && res.data.error) || 'Could not post job';
        });
    };
});

// ---- Recruiter dashboard: their postings + applicants for a selected posting ----
app.controller('DashboardController', function ($scope, $http, API_BASE) {
    $scope.postings = [];
    $scope.selectedJob = null;
    $scope.applicants = [];
    $scope.loading = true;

    $http.get(API_BASE + '/my_postings.php').then(function (res) {
        $scope.postings = res.data.postings;
        $scope.loading = false;
    }, function () {
        $scope.loading = false;
    });

    $scope.viewApplicants = function (job) {
        $scope.selectedJob = job;
        $http.get(API_BASE + '/applicants.php', { params: { job_id: job._id } }).then(function (res) {
            $scope.applicants = res.data.applicants;
        });
    };

    $scope.updateStatus = function (applicant, status) {
        $http.post(API_BASE + '/update_status.php', {
            application_id: applicant.id,
            status: status
        }).then(function () {
            applicant.status = status;
        });
    };
});

// ---- Student "My Applications" page ----
app.controller('MyApplicationsController', function ($scope, $http, API_BASE) {
    $scope.applications = [];
    $scope.loading = true;

    $http.get(API_BASE + '/my_applications.php').then(function (res) {
        $scope.applications = res.data.applications;
        $scope.loading = false;
    }, function () {
        $scope.loading = false;
    });
});

