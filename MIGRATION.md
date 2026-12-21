# Migration Guide: PHP SDK

This guide covers upgrading from **v2 to v3** (below) and migrating from the BambooHR PHP SDK v1 (or direct API usage) to v2 ([jump to v1 → v2](#migrating-from-v1-to-v2)).

> **New to the SDK?** If you're starting fresh (not migrating), see **[GETTING_STARTED.md](GETTING_STARTED.md)** for a step-by-step guide to making your first API call.

## Upgrading from v2 to v3

SDK 3.0 is regenerated from the current public OpenAPI spec and requires a newer PHP. Most code keeps working; check these first.

### 1. PHP 8.5 or later

`composer.json` now requires `php: ^8.5`. On PHP 8.1–8.4, stay on `bamboohr/api` `^2.0` until you can upgrade PHP.

### 2. `getEmployee()` argument order changed

The employee ID now comes **first**, and `fields` is optional:

```php
// v2
$employee = $client->employees()->getEmployee('firstName,lastName,hireDate', $employeeId);

// v3
$employee = $client->employees()->getEmployee($employeeId, 'firstName,lastName,hireDate');
```

This does not raise a type error: both arguments are strings, so a v2-style call sends the field list as the employee ID and fails with a `ResourceNotFoundException` (404). Search your code for `getEmployee(` and swap the first two arguments.

The third argument, `$only_current`, now defaults to `true` (was `false`). Pass `false` explicitly if you relied on future-dated values from history table fields.

### 3. `getEmployee()` returns `GetEmployeeResponse`

The return type changed from `BhrSdk\Model\Employee` to `BhrSdk\Model\GetEmployeeResponse`. Update any type hints or `instanceof` checks. It now returns every field you request:

```php
$employee = $client->employees()->getEmployee($employeeId, 'firstName,hireDate,displayName,customShirtSize');

$employee->getFirstName();                       // fields the schema names have typed getters
$employee->getHireDate();
$employee->getAdditionalProperty('displayName');  // fields it does not name, incl. custom fields
$employee['customShirtSize'];                     // array access by API field name works for both
$employee->getAdditionalProperties();             // every unnamed field, keyed by API name
```

`setAdditionalProperty()` sends extra fields on request models, e.g. custom fields when updating an employee.

### 4. Other methods with a new argument order

Like `getEmployee()`, these now take their required arguments first:

```php
// login: application key, user and password are now the first three arguments
$api->login($applicationKey, $user, $password);   // v2: login($accept, $applicationKey, $user, $password)

// requestCustomReport: the report request body comes first, format is optional
$api->requestCustomReport($request, null, 'JSON'); // v2: requestCustomReport('JSON', $request)
```

Several other methods gained optional parameters or new defaults, for example `listReports()` now defaults to `$page = 1, $page_size = 500`. These do not break existing calls.

### 5. Renamed methods and API classes

Method names now follow the spec's current operation IDs. Every 2.x endpoint is still available, but 77 methods were renamed or moved to a different API class. `$client->tabularData()` and `$client->lastChangeInformation()` were removed; their methods are now under `$client->changeTracking()` and `$client->employeeTables()`.

<details>
<summary>Full 2.x → 3.0 method map (77 methods)</summary>

| 2.x | 3.0 | Endpoint |
|---|---|---|
| `accountInformation()->getListOfUsers()` | `accountInformation()->listUsers()` | `GET /api/v1/meta/users` |
| `accountInformation()->metadataAddOrUpdateValuesForListFields()` | `fieldMetadata()->updateListFieldValues()` | `PUT /api/v1/meta/lists/{listFieldId}` |
| `accountInformation()->metadataGetAListOfFields()` | `fieldMetadata()->listFields()` | `GET /api/v1/meta/fields` |
| `accountInformation()->metadataGetAListOfTabularFields()` | `fieldMetadata()->listTabularFields()` | `GET /api/v1/meta/tables` |
| `accountInformation()->metadataGetDetailsForListFields()` | `fieldMetadata()->listListFields()` | `GET /api/v1/meta/lists` |
| `applicantTracking()->addNewCandidate()` | `applicantTracking()->createCandidate()` | `POST /api/v1/applicant_tracking/application` |
| `applicantTracking()->addNewJobOpening()` | `applicantTracking()->createJobOpening()` | `POST /api/v1/applicant_tracking/job_opening` |
| `applicantTracking()->getCompanyLocations()` | `applicantTracking()->listCompanyLocations()` | `GET /api/v1/applicant_tracking/locations` |
| `applicantTracking()->postApplicantStatus()` | `applicantTracking()->updateApplicantStatus()` | `POST /api/v1/applicant_tracking/applications/{applicationId}/status` |
| `applicantTracking()->postApplicationComment()` | `applicantTracking()->createApplicationComment()` | `POST /api/v1/applicant_tracking/applications/{applicationId}/comments` |
| `benefits()->addEmployeeDependent()` | `benefits()->createEmployeeDependent()` | `POST /api/v1/employeedependents` |
| `benefits()->getBenefitCoverages()` | `benefits()->listBenefitCoverages()` | `GET /api/v1/benefitcoverages` |
| `benefits()->getBenefitDeductionTypes()` | `benefits()->listBenefitDeductionTypes()` | `GET /api/v1/benefits/settings/deduction_types/all` |
| `benefits()->getEmployeeDependents()` | `benefits()->listEmployeeDependents()` | `GET /api/v1/employeedependents` |
| `benefits()->getMemberBenefit()` | `benefits()->listMemberBenefitEvents()` | `GET /api/v1/benefit/member_benefit` |
| `companyFiles()->addCompanyFileCategory()` | `companyFiles()->createCompanyFileCategory()` | `POST /api/v1/files/categories` |
| `customReports()->getByReportId()` | `customReports()->getReportById()` | `GET /api/v1/custom-reports/{reportId}` |
| `datasets()->getDataFromDataset()` | `datasets()->getDataFromDatasetV1()` | `POST /api/v1/datasets/{datasetName}` |
| `datasets()->getDatasets()` | `datasets()->listDatasetsV1()` | `GET /api/v1/datasets` |
| `datasets()->getFieldOptions()` | `datasets()->getFieldOptionsV1()` | `POST /api/v1/datasets/{datasetName}/field-options` |
| `datasets()->getFieldsFromDataset()` | `datasets()->getFieldsFromDatasetV1()` | `GET /api/v1/datasets/{datasetName}/fields` |
| `employeeFiles()->addEmployeeFileCategory()` | `employeeFiles()->createEmployeeFileCategory()` | `POST /api/v1/employees/files/categories` |
| `employees()->addEmployee()` | `employees()->createEmployee()` | `POST /api/v1/employees` |
| `employees()->getEmployeesList()` | `employees()->listEmployees()` | `GET /api/v1/employees` |
| `goals()->getCanCreateGoal()` | `goals()->getGoalCreationPermission()` | `GET /api/v1/performance/employees/{employeeId}/goals/canCreateGoals` |
| `goals()->getGoalComments()` | `goals()->listGoalComments()` | `GET /api/v1/performance/employees/{employeeId}/goals/{goalId}/comments` |
| `goals()->getGoals()` | `goals()->listGoals()` | `GET /api/v1/performance/employees/{employeeId}/goals` |
| `goals()->getGoalsAlignmentOptions()` | `goals()->getAlignableGoalOptions()` | `GET /api/v1/performance/employees/{employeeId}/goals/alignmentOptions` |
| `goals()->getGoalsShareOptions()` | `goals()->listGoalShareOptions()` | `GET /api/v1/performance/employees/{employeeId}/goals/shareOptions` |
| `goals()->postCloseGoal()` | `goals()->closeGoal()` | `POST /api/v1/performance/employees/{employeeId}/goals/{goalId}/close` |
| `goals()->postGoal()` | `goals()->createGoal()` | `POST /api/v1/performance/employees/{employeeId}/goals` |
| `goals()->postGoalComment()` | `goals()->createGoalComment()` | `POST /api/v1/performance/employees/{employeeId}/goals/{goalId}/comments` |
| `goals()->postReopenGoal()` | `goals()->reopenGoal()` | `POST /api/v1/performance/employees/{employeeId}/goals/{goalId}/reopen` |
| `goals()->putGoalComment()` | `goals()->updateGoalComment()` | `PUT /api/v1/performance/employees/{employeeId}/goals/{goalId}/comments/{commentId}` |
| `goals()->putGoalMilestoneProgress()` | `goals()->updateGoalMilestoneProgress()` | `PUT /api/v1/performance/employees/{employeeId}/goals/{goalId}/milestones/{milestoneId}/progress` |
| `goals()->putGoalProgress()` | `goals()->updateGoalProgress()` | `PUT /api/v1/performance/employees/{employeeId}/goals/{goalId}/progress` |
| `goals()->putGoalSharedWith()` | `goals()->updateGoalSharing()` | `PUT /api/v1/performance/employees/{employeeId}/goals/{goalId}/sharedWith` |
| `goals()->putGoalV1()` | `goals()->updateGoalV1()` | `PUT /api/v1/performance/employees/{employeeId}/goals/{goalId}` |
| `goals()->putGoalV11()` | `goals()->updateGoalV11()` | `PUT /api/v1_1/performance/employees/{employeeId}/goals/{goalId}` |
| `hours()->addTimeTrackingBulk()` | `hours()->createOrUpdateTimeTrackingHourRecords()` | `POST /api/v1/timetracking/record` |
| `hours()->addTimeTrackingHourRecord()` | `hours()->createTimeTrackingHourRecord()` | `POST /api/v1/timetracking/add` |
| `hours()->deleteTimeTrackingById()` | `hours()->deleteTimeTrackingHourRecord()` | `DELETE /api/v1/timetracking/delete/{id}` |
| `hours()->editTimeTrackingRecord()` | `hours()->updateTimeTrackingRecord()` | `PUT /api/v1/timetracking/adjust` |
| `lastChangeInformation()->getChangedEmployeeIds()` | `changeTracking()->getChangedEmployeeIds()` | `GET /api/v1/employees/changed` |
| `tabularData()->addEmployeeTableRow()` | `employeeTables()->createTableRowV1()` | `POST /api/v1/employees/{id}/tables/{table}` |
| `tabularData()->addEmployeeTableRowV1()` | `employeeTables()->createTableRowV11()` | `POST /api/v1_1/employees/{id}/tables/{table}` |
| `tabularData()->deleteEmployeeTableRowV1()` | `employeeTables()->deleteEmployeeTableRow()` | `DELETE /api/v1/employees/{id}/tables/{table}/{rowId}` |
| `tabularData()->getChangedEmployeeTableData()` | `changeTracking()->getChangedEmployeeTableData()` | `GET /api/v1/employees/changed/tables/{table}` |
| `tabularData()->getEmployeeTableRow()` | `employeeTables()->getEmployeeTableData()` | `GET /api/v1/employees/{id}/tables/{table}` |
| `tabularData()->updateEmployeeTableRow()` | `employeeTables()->updateTableRowV1()` | `POST /api/v1/employees/{id}/tables/{table}/{rowId}` |
| `tabularData()->updateEmployeeTableRowV()` | `employeeTables()->updateTableRowV11()` | `POST /api/v1_1/employees/{id}/tables/{table}/{rowId}` |
| `timeOff()->getAListOfWhoIsOut()` | `timeOff()->listWhosOut()` | `GET /api/v1/time_off/whos_out` |
| `timeOff()->getTimeOffPolicies()` | `timeOff()->listTimeOffPolicies()` | `GET /api/v1/meta/time_off/policies` |
| `timeOff()->getTimeOffTypes()` | `timeOff()->listTimeOffTypes()` | `GET /api/v1/meta/time_off/types` |
| `timeOff()->timeOffAddATimeOff()` | `timeOff()->createTimeOff()` | `PUT /api/v1/employees/{employeeId}/time_off/request` |
| `timeOff()->timeOffAddATimeOffHistoryItemForTimeOff()` | `timeOff()->createTimeOffHistory()` | `PUT /api/v1/employees/{employeeId}/time_off/history` |
| `timeOff()->timeOffAdjustTimeOffBalance()` | `timeOff()->adjustTimeOffBalance()` | `PUT /api/v1/employees/{employeeId}/time_off/balance_adjustment` |
| `timeOff()->timeOffAssignTimeOffPoliciesForAnEmployee()` | `timeOff()->assignTimeOffPoliciesV1()` | `PUT /api/v1/employees/{employeeId}/time_off/policies` |
| `timeOff()->timeOffAssignTimeOffPoliciesForAnEmployeeV11()` | `timeOff()->assignTimeOffPoliciesV11()` | `PUT /api/v1_1/employees/{employeeId}/time_off/policies` |
| `timeOff()->timeOffChangeARequestStatus()` | `timeOff()->updateTimeOffRequestStatus()` | `PUT /api/v1/time_off/requests/{requestId}/status` |
| `timeOff()->timeOffEstimateFutureTimeOffBalances()` | `timeOff()->getTimeOffBalance()` | `GET /api/v1/employees/{employeeId}/time_off/calculator` |
| `timeOff()->timeOffGetTimeOffRequests()` | `timeOff()->listTimeOffRequests()` | `GET /api/v1/time_off/requests` |
| `timeOff()->timeOffListTimeOffPoliciesForEmployee()` | `timeOff()->listEmployeeTimeOffPoliciesV1()` | `GET /api/v1/employees/{employeeId}/time_off/policies` |
| `timeOff()->timeOffListTimeOffPoliciesForEmployeeV11()` | `timeOff()->listEmployeeTimeOffPoliciesV11()` | `GET /api/v1_1/employees/{employeeId}/time_off/policies` |
| `timeTracking()->addEditTimesheetClockEntries()` | `timeTracking()->createOrUpdateTimesheetClockEntries()` | `POST /api/v1/time_tracking/clock_entries/store` |
| `timeTracking()->addEditTimesheetHourEntries()` | `timeTracking()->createOrUpdateTimesheetHourEntries()` | `POST /api/v1/time_tracking/hour_entries/store` |
| `timeTracking()->addTimesheetClockInEntry()` | `timeTracking()->createTimesheetClockInEntry()` | `POST /api/v1/time_tracking/employees/{employeeId}/clock_in` |
| `timeTracking()->addTimesheetClockOutEntry()` | `timeTracking()->createTimesheetClockOutEntry()` | `POST /api/v1/time_tracking/employees/{employeeId}/clock_out` |
| `timeTracking()->getTimesheetEntries()` | `timeTracking()->listTimesheetEntries()` | `GET /api/v1/time_tracking/timesheet_entries` |
| `training()->addNewEmployeeTrainingRecord()` | `training()->createEmployeeTrainingRecord()` | `POST /api/v1/training/record/employee/{employeeId}` |
| `training()->addTrainingCategory()` | `training()->createTrainingCategory()` | `POST /api/v1/training/category` |
| `training()->addTrainingType()` | `training()->createTrainingType()` | `POST /api/v1/training/type` |
| `webhooks()->getMonitorFields()` | `webhooks()->listMonitorFields()` | `GET /api/v1/webhooks/monitor_fields` |
| `webhooks()->getWebhookList()` | `webhooks()->listWebhooks()` | `GET /api/v1/webhooks` |
| `webhooks()->getWebhookLogs()` | `webhooks()->listWebhookLogs()` | `GET /api/v1/webhooks/{id}/log` |
| `webhooks()->postWebhook()` | `webhooks()->createWebhook()` | `POST /api/v1/webhooks` |
| `webhooks()->putWebhook()` | `webhooks()->updateWebhook()` | `PUT /api/v1/webhooks/{id}` |

</details>

### 6. Other generated classes

Many models were added, renamed or removed to match the spec. Fields typed as a union of plain types (for example the field `id` from `listFields()`, an int or a dotted string) are now returned as plain values instead of empty objects. If a model you import no longer exists, check `lib/Model/` or your IDE's autocomplete for its new name, and see [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

---

# Migrating from v1 to v2

## Table of Contents

1. [Breaking Changes](#breaking-changes)
2. [Authentication Migration](#authentication-migration)
3. [API Client Migration](#api-client-migration)
4. [Common Patterns](#common-patterns)
5. [OAuth Token Management](#oauth-token-management)
6. [Error Handling](#error-handling)
7. [Best Practices](#best-practices)

---

## ⚠️ Important Notes

### Return Types
`getEmployee()` returns a `GetEmployeeResponse` model. Use its getters, or array access with the API field name:

```php
$employee = $api->getEmployee('123', 'firstName,lastName,displayName');
echo $employee->getFirstName();              // typed getter for a field the schema names
echo $employee['firstName'];                 // array access by API field name also works
echo $employee['displayName'];               // fields the schema does not name (incl. custom fields)
print_r($employee->getAdditionalProperties());
```

### Parameter Order
In SDK 3.0, `getEmployee()` takes the **employee ID first**, then the fields:

```php
// ✅ Correct (3.0+) - ID first, then fields
$employee = $api->getEmployee('123', 'firstName,lastName');

// ❌ Wrong in 3.0 - this is the 2.x order; it requests an employee whose ID is the field list
$employee = $api->getEmployee('firstName,lastName', '123');
```

### Known SDK Limitations
Some SDK methods have incomplete implementations:
- `getEmployeesDirectory()` - May return incomplete model, use array access
- Several methods return `void` due to OpenAPI spec issues (missing return statements in generated code)

When in doubt, check method signatures in `lib/Api/` or use your IDE's autocomplete.

---

## Breaking Changes

### 1. Minimum PHP Version

**Old:** PHP 7.4+  
**New:** PHP 8.1+

**Migration:** Update your PHP version to 8.1 or higher.

```bash
# Check your PHP version
php -v
```

### 2. Namespace Changes

**Old:** `BambooHR\API\`  
**New:** `BhrSdk\`

**Migration:** Update all namespace imports:

```php
// Old
use BambooHR\API\BambooAPI;
use BambooHR\API\BambooHTTPException;

// New
use BhrSdk\Client\ApiClient;
use BhrSdk\ApiException;
```

### 3. Client Initialization

The SDK now uses a fluent builder pattern instead of constructor-based configuration.

**Old:**
```php
$bamboo = new BambooAPI($subdomain, $apiKey);
```

**New:**
```php
$client = (new ApiClient())
    ->withApiKey($apiKey)
    ->forCompany($subdomain)
    ->build();
```

### 4. Method Return Types

All methods now have strict return types. Update your code to handle typed responses.

---

## Authentication Migration

### API Key Authentication

#### Old Approach (v1)
```php
// SDK v1
$bamboo = new BambooAPI('mycompany', 'api_key_here');

// Direct API usage
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://mycompany.bamboohr.com/v1/employees/directory');
curl_setopt($ch, CURLOPT_USERPWD, 'api_key_here:x');
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
```

#### New Approach (v2)
```php
use BhrSdk\Client\ApiClient;

$client = (new ApiClient())
    ->withApiKey('api_key_here')
    ->forCompany('mycompany')
    ->build();

// Use the client
$employeesApi = $client->employees();
$directory = $employeesApi->getEmployeesDirectory();
```

### OAuth 2.0 Authentication (New in v2)

#### Basic OAuth (Static Token)
```php
use BhrSdk\Client\ApiClient;

$client = (new ApiClient())
    ->withOAuth('your_access_token_here')
    ->forCompany('mycompany')
    ->build();
```

#### OAuth with Automatic Token Refresh (New in v2)
```php
use BhrSdk\Client\ApiClient;

$client = (new ApiClient())
    ->withOAuthRefresh(
        accessToken: 'current_access_token',
        refreshToken: 'refresh_token',
        clientId: 'your_client_id',
        clientSecret: 'your_client_secret',
        expiresIn: 3600 // Optional: seconds until expiration
    )
    ->onTokenRefresh(function ($newAccess, $newRefresh, $oldAccess, $oldRefresh) {
        // Save new tokens to your database
        saveTokensToDatabase($newAccess, $newRefresh);
    })
    ->forCompany('mycompany')
    ->build();
```

### Migrating from API Key to OAuth

**Step 1:** Obtain OAuth credentials from [BambooHR Developer Portal](https://developers.bamboohr.com/).  
**Step 2:** Implement OAuth authorization flow  
**Step 3:** Store tokens securely  
**Step 4:** Update your client initialization

```php
// Old: API Key
$client = (new ApiClient())
    ->withApiKey($_ENV['BAMBOO_API_KEY'])
    ->forCompany('mycompany')
    ->build();

// New: OAuth with auto-refresh
$tokens = getTokensFromDatabase(); // Your token storage

$client = (new ApiClient())
    ->withOAuthRefresh(
        accessToken: $tokens['access_token'],
        refreshToken: $tokens['refresh_token'],
        clientId: $_ENV['OAUTH_CLIENT_ID'],
        clientSecret: $_ENV['OAUTH_CLIENT_SECRET'],
        expiresIn: $tokens['expires_in'] ?? null
    )
    ->onTokenRefresh(function ($newAccess, $newRefresh) {
        updateTokensInDatabase($newAccess, $newRefresh);
    })
    ->forCompany('mycompany')
    ->build();
```

---

## API Client Migration

### Getting Employee Data

#### Old Approach
```php
// SDK v1
$bamboo = new BambooAPI('mycompany', 'api_key');
$employee = $bamboo->getEmployee('123');

// Direct API
$url = 'https://mycompany.bamboohr.com/v1/employees/123';
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_USERPWD, 'api_key:x');
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$employee = json_decode($response, true);
```

#### New Approach
```php
use BhrSdk\Client\ApiClient;

$client = (new ApiClient())
    ->withApiKey('api_key')
    ->forCompany('mycompany')
    ->build();

$employeesApi = $client->employees();
$employee = $employeesApi->getEmployee('123', 'firstName,lastName,workEmail');
```

### Creating/Updating Employees

#### Old Approach
```php
// SDK v1
$bamboo = new BambooAPI('mycompany', 'api_key');
$bamboo->updateEmployee(123, [
    'firstName' => 'John',
    'lastName' => 'Doe'
]);
```

#### New Approach
```php
use BhrSdk\Client\ApiClient;
use BhrSdk\Model\EmployeeUpdateRequest;

$client = (new ApiClient())
    ->withApiKey('api_key')
    ->forCompany('mycompany')
    ->build();

$employeesApi = $client->employees();
$updateRequest = new EmployeeUpdateRequest([
    'firstName' => 'John',
    'lastName' => 'Doe'
]);

$employeesApi->updateEmployee('123', $updateRequest);
```

### Handling Time Off Requests

#### Old Approach
```php
// Direct API
$url = 'https://mycompany.bamboohr.com/v1/time_off/requests';
$data = json_encode([
    'employeeId' => '123',
    'start' => '2024-01-15',
    'end' => '2024-01-19',
    'timeOffTypeId' => '1'
]);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_USERPWD, 'api_key:x');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$response = curl_exec($ch);
```

#### New Approach
```php
use BhrSdk\Client\ApiClient;
use BhrSdk\Model\TimeOffAddATimeOffRequestRequest;

$client = (new ApiClient())
    ->withApiKey('api_key')
    ->forCompany('mycompany')
    ->build();

$timeOffApi = $client->timeOff();
$request = new TimeOffAddATimeOffRequestRequest([
    'employeeId' => 123,
    'start' => '2024-01-15',
    'end' => '2024-01-19',
    'timeOffTypeId' => 1,
    'status' => 'approved'
]);

$response = $timeOffApi->timeOffAddATimeOffRequest($request);
```

---

## Common Patterns

### 1. Listing All Employees

#### Old Pattern
```php
$bamboo = new BambooAPI('mycompany', 'api_key');
$directory = $bamboo->getDirectory();

foreach ($directory['employees'] as $employee) {
    echo $employee['displayName'] . "\n";
}
```

#### New Pattern
```php
$client = (new ApiClient())
    ->withApiKey('api_key')
    ->forCompany('mycompany')
    ->build();

$employeesApi = $client->employees();
// Note: getEmployeesDirectory may return incomplete data due to SDK bug
// Consider using getEmployeesList() instead
$directory = $employeesApi->getEmployeesDirectory();

// Use array access since SDK model may be incomplete
$employees = $directory['employees'] ?? [];
foreach ($employees as $employee) {
    $displayName = $employee['displayName'] ?? $employee->displayName ?? 'Unknown';
    echo $displayName . "\n";
}
```

### 2. Error Handling

#### Old Pattern
```php
try {
    $employee = $bamboo->getEmployee('123');
} catch (BambooHTTPException $e) {
    if ($e->getCode() === 404) {
        echo "Employee not found";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
```

#### New Pattern
```php
use BhrSdk\ApiException;

try {
    // Note: getEmployee returns array<string,mixed>, use array access
    $employee = $employeesApi->getEmployee('123', 'firstName,lastName');
    echo "Name: {$employee['firstName']} {$employee['lastName']}";
} catch (ApiException $e) {
    $statusCode = $e->getCode();
    
    if ($statusCode === 404) {
        echo "Employee not found";
    } elseif ($statusCode === 401) {
        echo "Authentication failed";
    } else {
        echo "API Error: " . $e->getMessage() . "\n";
        echo "Response Body: " . $e->getResponseBody() . "\n";
    }
}
```

### 3. Custom Reports

#### Old Pattern
```php
$reportId = 123;
$format = 'JSON';
$bamboo = new BambooAPI('mycompany', 'api_key');
$report = $bamboo->getCustomReport($reportId, $format);
```

#### New Pattern
```php
$client = (new ApiClient())
    ->withApiKey('api_key')
    ->forCompany('mycompany')
    ->build();

$reportsApi = $client->reports();
$report = $reportsApi->requestCustomReport(
    id: '123',
    format: 'JSON',
    onlyCurrent: true
);
```

### 4. File Downloads

#### Old Pattern
```php
$url = "https://mycompany.bamboohr.com/v1/employees/123/files/456";
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_USERPWD, 'api_key:x');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$fileContent = curl_exec($ch);

file_put_contents('downloaded_file.pdf', $fileContent);
```

#### New Pattern
```php
$client = (new ApiClient())
    ->withApiKey('api_key')
    ->forCompany('mycompany')
    ->build();

$filesApi = $client->files();
$file = $filesApi->downloadEmployeeFile('123', '456');

// File is returned as SplFileObject
file_put_contents('downloaded_file.pdf', $file->fread($file->getSize()));
```

---

## OAuth Token Management

### Storing Tokens Securely

**Bad Practice (Old):**
```php
// Don't do this!
$_SESSION['access_token'] = $token;
file_put_contents('tokens.json', json_encode($tokens));
```

**Best Practice (New):**
```php
// Use encrypted database storage
function saveTokens(string $userId, string $accessToken, string $refreshToken, int $expiresIn): void {
    $pdo = getDatabaseConnection();
    
    $stmt = $pdo->prepare('
        INSERT INTO oauth_tokens (user_id, access_token, refresh_token, expires_at)
        VALUES (:user_id, :access_token, :refresh_token, :expires_at)
        ON DUPLICATE KEY UPDATE
            access_token = :access_token,
            refresh_token = :refresh_token,
            expires_at = :expires_at
    ');
    
    $stmt->execute([
        'user_id' => $userId,
        'access_token' => encryptToken($accessToken),
        'refresh_token' => encryptToken($refreshToken),
        'expires_at' => date('Y-m-d H:i:s', time() + $expiresIn)
    ]);
}

function getTokens(string $userId): array {
    $pdo = getDatabaseConnection();
    
    $stmt = $pdo->prepare('
        SELECT access_token, refresh_token, 
               UNIX_TIMESTAMP(expires_at) - UNIX_TIMESTAMP() as expires_in
        FROM oauth_tokens
        WHERE user_id = :user_id
    ');
    
    $stmt->execute(['user_id' => $userId]);
    $tokens = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'access_token' => decryptToken($tokens['access_token']),
        'refresh_token' => decryptToken($tokens['refresh_token']),
        'expires_in' => max(0, (int)$tokens['expires_in'])
    ];
}
```

### Implementing Token Refresh Callback

```php
use BhrSdk\Client\ApiClient;

$tokens = getTokens($userId);

$client = (new ApiClient())
    ->withOAuthRefresh(
        accessToken: $tokens['access_token'],
        refreshToken: $tokens['refresh_token'],
        clientId: $_ENV['OAUTH_CLIENT_ID'],
        clientSecret: $_ENV['OAUTH_CLIENT_SECRET'],
        expiresIn: $tokens['expires_in']
    )
    ->onTokenRefresh(function ($newAccess, $newRefresh, $oldAccess, $oldRefresh) use ($userId) {
        // Automatically called when tokens are refreshed
        saveTokens($userId, $newAccess, $newRefresh, 3600);
        
        // Optional: Log token refresh for debugging
        error_log("OAuth tokens refreshed for user: $userId");
        
        // Optional: Notify monitoring system
        notifyTokenRefresh($userId);
    })
    ->forCompany('mycompany')
    ->build();

// Now use the client normally - token refresh is automatic!
$employeesApi = $client->employees();
$directory = $employeesApi->getEmployeesDirectory();
```

---

## Error Handling

The SDK provides **two approaches** for error handling: single catch with switch statement, or multiple specific exception catches.

### Approach 1: Single Catch with Switch (Traditional)

```php
use BhrSdk\ApiException;

try {
    $employee = $employeesApi->getEmployee('123', 'firstName,lastName');
    
} catch (ApiException $e) {
    $statusCode = $e->getCode();
    
    switch ($statusCode) {
        case 400:
            // Bad request
            break;
        case 401:
            // Authentication failed
            redirectToLogin();
            break;
        case 404:
            // Not found
            break;
        case 429:
            // Rate limited
            retryWithBackoff();
            break;
        default:
            error_log("API Error [$statusCode]: {$e->getMessage()}");
    }
}
```

### Approach 2: Specific Exception Types (Recommended)

SDK v2 provides **dedicated exception classes for each HTTP status code**:

```php
use BhrSdk\ApiException;
use BhrSdk\Exceptions\BadRequestException;
use BhrSdk\Exceptions\AuthenticationFailedException;
use BhrSdk\Exceptions\PermissionDeniedException;
use BhrSdk\Exceptions\ResourceNotFoundException;
use BhrSdk\Exceptions\RateLimitExceededException;

try {
    $employee = $employeesApi->getEmployee('123', 'firstName,lastName');
    
} catch (BadRequestException $e) {
    // 400 - Invalid request parameters
    echo "Bad Request:\n";
    foreach ($e->getPotentialCauses() as $cause) {
        echo "  - {$cause}\n";
    }
    foreach ($e->getDebuggingTips() as $tip) {
        echo "  - {$tip}\n";
    }
    
} catch (AuthenticationFailedException $e) {
    // 401 - Authentication failed
    error_log("Authentication failed: " . $e->getMessage());
    redirectToLogin();
    
} catch (PermissionDeniedException $e) {
    // 403 - Insufficient permissions
    error_log("Permission denied: " . $e->getMessage());
    showPermissionError();
    
} catch (ResourceNotFoundException $e) {
    // 404 - Resource not found
    error_log("Resource not found: " . $e->getMessage());
    show404Page();
    
} catch (RateLimitExceededException $e) {
    // 429 - Too many requests
    error_log("Rate limited: " . $e->getMessage());
    retryWithBackoff();
    
} catch (ApiException $e) {
    // Fallback for other status codes
    error_log("API Error [{$e->getCode()}]: {$e->getMessage()}");
}
```

### Available Specific Exceptions

| Exception | Status | Description |
|-----------|--------|-------------|
| `BadRequestException` | 400 | Invalid request parameters |
| `AuthenticationFailedException` | 401 | Authentication failed |
| `PermissionDeniedException` | 403 | Insufficient permissions |
| `ResourceNotFoundException` | 404 | Resource not found |
| `MethodNotAllowedException` | 405 | HTTP method not allowed |
| `RequestTimeoutException` | 408 | Request timeout |
| `ConflictException` | 409 | Resource conflict |
| `PayloadTooLargeException` | 413 | Request payload too large |
| `UnsupportedMediaTypeException` | 415 | Unsupported media type |
| `UnprocessableEntityException` | 422 | Validation errors |
| `RateLimitExceededException` | 429 | Rate limit exceeded |
| `InternalServerErrorException` | 500 | Server error |
| `NotImplementedException` | 501 | Not implemented |
| `BadGatewayException` | 502 | Bad gateway |
| `ServiceUnavailableException` | 503 | Service unavailable |
| `GatewayTimeoutException` | 504 | Gateway timeout |
| `InsufficientStorageException` | 507 | Insufficient storage |
| `NetworkReadTimeoutException` | 598 | Network read timeout |

All exceptions are in the `BhrSdk\Exceptions` namespace and extend either `ClientException` (4xx) or `ServerException` (5xx).

### Exception Helper Methods

Each specific exception provides:

- **`getPotentialCauses()`**: Array of possible reasons for the error
- **`getDebuggingTips()`**: Array of suggestions for fixing the error
- **`getCode()`**: HTTP status code
- **`getMessage()`**: Error message
- **`getResponseBody()`**: Raw response body
- **`getResponseHeaders()`**: Response headers

**Example using helper methods:**

```php
try {
    $employee = $employeesApi->getEmployee('123', 'firstName,lastName');
} catch (BadRequestException $e) {
    echo "Error: {$e->getMessage()}\n\n";
    
    echo "Potential causes:\n";
    foreach ($e->getPotentialCauses() as $cause) {
        echo "  • {$cause}\n";
    }
    
    echo "\nDebugging tips:\n";
    foreach ($e->getDebuggingTips() as $tip) {
        echo "  • {$tip}\n";
    }
}
```

---

## Best Practices

### 1. Client Reuse

**❌ Bad - Creating new client for each request:**
```php
function getEmployee($id) {
    $client = (new ApiClient())
        ->withApiKey('api_key')
        ->forCompany('mycompany')
        ->build();
    
    return $client->employees()->getEmployee($id, 'firstName,lastName');
}
```

**✅ Good - Reuse client instance:**
```php
class BambooHRService {
    private ApiClient $client;
    
    public function __construct() {
        $this->client = (new ApiClient())
            ->withApiKey($_ENV['BAMBOO_API_KEY'])
            ->forCompany($_ENV['BAMBOO_COMPANY'])
            ->build();
    }
    
    public function getEmployee(string $id): array {
        return $this->client->employees()->getEmployee($id, 'firstName,lastName');
    }
}
```

### 2. Environment Configuration

**❌ Bad - Hardcoded values:**
```php
$client = (new ApiClient())
    ->withApiKey('abc123')
    ->forCompany('mycompany')
    ->build();
```

**✅ Good - Use environment variables:**
```php
// .env file
BAMBOO_API_KEY=your_api_key_here
BAMBOO_COMPANY=mycompany
OAUTH_CLIENT_ID=your_client_id
OAUTH_CLIENT_SECRET=your_client_secret

// Code
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$client = (new ApiClient())
    ->withApiKey($_ENV['BAMBOO_API_KEY'])
    ->forCompany($_ENV['BAMBOO_COMPANY'])
    ->build();
```

### 3. Retry Configuration

The SDK includes **built-in automatic retry** with exponential backoff:

**✅ Recommended - Use built-in retry:**
```php
$client = (new ApiClient())
    ->withApiKey($_ENV['BAMBOO_API_KEY'])
    ->forCompany($_ENV['BAMBOO_COMPANY'])
    ->withRetries(3)  // Retry up to 3 times (max 5)
    ->build();

// Default retryable status codes: [408, 429, 504, 598]
// Automatically retried with exponential backoff

// Customize which status codes trigger retries:
$client->getConfig()->setRetryableStatusCodes([429, 500, 502, 503]);
```

**Benefits:**
- Automatic exponential backoff (1s, 2s, 4s, 8s...)
- Configurable retry count (0-5)
- Configurable status codes to retry
- No manual retry logic needed
- Works across all API calls

**❌ Avoid - Manual retry logic:**
```php
// Don't write custom retry loops unless you need
// very specific retry behavior beyond what's built-in
function manualRetry($api, $id) {
    for ($i = 0; $i < 3; $i++) {
        try {
            return $api->getEmployee($id, 'firstName,lastName');
        } catch (ApiException $e) {
            if ($i === 2) throw $e;
            sleep(pow(2, $i));
        }
    }
}
```

### 4. Logging

**Enable SDK logging for debugging:**
```php
use BhrSdk\Client\ApiClient;
use BhrSdk\Client\Logger\SecureLogger;
use Psr\Log\LogLevel;

// Create a PSR-3 compatible logger
$logger = new SecureLogger(
    filePath: '/var/log/bamboo-api.log',
    logLevel: LogLevel::DEBUG
);

$client = (new ApiClient())
    ->withApiKey($_ENV['BAMBOO_API_KEY'])
    ->forCompany($_ENV['BAMBOO_COMPANY'])
    ->withLogger($logger)
    ->build();

// Logs will now include API requests, responses, and token refreshes
// Note: Sensitive data (tokens, passwords) are automatically redacted
```

### 5. Testing

**Use dependency injection for testability:**
```php
interface BambooHRClientInterface {
    public function getEmployee(string $id): array;
}

class BambooHRClient implements BambooHRClientInterface {
    private ApiClient $client;
    
    public function __construct(ApiClient $client) {
        $this->client = $client;
    }
    
    public function getEmployee(string $id): array {
        return $this->client->employees()->getEmployee($id, 'firstName,lastName');
    }
}

// In tests
class BambooHRClientTest extends TestCase {
    public function testGetEmployee(): void {
        $mockClient = $this->createMock(ApiClient::class);
        // ... setup mock expectations
        
        $service = new BambooHRClient($mockClient);
        $employee = $service->getEmployee('123');
        
        $this->assertEquals('John', $employee['firstName']);
    }
}
```

---

## Complete Migration Example

Here's a complete example showing migration from v1 to v2:

### Before (SDK v1)

```php
<?php
require_once 'vendor/autoload.php';

use BambooHR\API\BambooAPI;
use BambooHR\API\BambooHTTPException;

$apiKey = 'your_api_key';
$subdomain = 'mycompany';

try {
    $bamboo = new BambooAPI($subdomain, $apiKey);
    
    // Get employee
    $employee = $bamboo->getEmployee('123');
    echo "Employee: " . $employee['firstName'] . " " . $employee['lastName'] . "\n";
    
    // Update employee
    $bamboo->updateEmployee('123', [
        'jobTitle' => 'Senior Developer'
    ]);
    
    // Get directory
    $directory = $bamboo->getDirectory();
    foreach ($directory['employees'] as $emp) {
        echo $emp['displayName'] . "\n";
    }
    
} catch (BambooHTTPException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
```

### After (SDK v2)

```php
<?php
require_once 'vendor/autoload.php';

use BhrSdk\Client\ApiClient;
use BhrSdk\Model\EmployeeUpdateRequest;
use BhrSdk\ApiException;
use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

try {
    // Initialize client with OAuth and auto-refresh
    $tokens = getStoredTokens($_SESSION['user_id']);
    
    $client = (new ApiClient())
        ->withOAuthRefresh(
            accessToken: $tokens['access_token'],
            refreshToken: $tokens['refresh_token'],
            clientId: $_ENV['OAUTH_CLIENT_ID'],
            clientSecret: $_ENV['OAUTH_CLIENT_SECRET'],
            expiresIn: $tokens['expires_in']
        )
        ->onTokenRefresh(function ($newAccess, $newRefresh) {
            updateStoredTokens($_SESSION['user_id'], $newAccess, $newRefresh);
        })
        ->forCompany($_ENV['BAMBOO_COMPANY'])
        ->build();
    
    $employeesApi = $client->employees();
    
    // Get employee
    $employee = $employeesApi->getEmployee('123', 'firstName,lastName,jobTitle');
    echo "Employee: {$employee['firstName']} {$employee['lastName']}\n";
    
    // Update employee
    $updateRequest = new EmployeeUpdateRequest([
        'jobTitle' => 'Senior Developer'
    ]);
    $employeesApi->updateEmployee('123', $updateRequest);
    
    // Get directory
    $directory = $employeesApi->getEmployeesDirectory();
    $employees = $directory['employees'] ?? [];
    foreach ($employees as $emp) {
        $displayName = $emp['displayName'] ?? $emp->displayName ?? 'Unknown';
        echo $displayName . "\n";
    }
    
} catch (ApiException $e) {
    error_log("BambooHR API Error [{$e->getCode()}]: {$e->getMessage()}");
    
    if ($e->getCode() === 401) {
        // Redirect to re-authenticate
        header('Location: /oauth/login');
    } else {
        echo "An error occurred. Please try again later.\n";
    }
}

// Helper functions
function getStoredTokens(string $userId): array {
    // Retrieve from database
    $pdo = getDatabaseConnection();
    $stmt = $pdo->prepare('SELECT * FROM oauth_tokens WHERE user_id = ?');
    $stmt->execute([$userId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function updateStoredTokens(string $userId, string $accessToken, string $refreshToken): void {
    // Update database
    $pdo = getDatabaseConnection();
    $stmt = $pdo->prepare('
        UPDATE oauth_tokens 
        SET access_token = ?, refresh_token = ?, updated_at = NOW()
        WHERE user_id = ?
    ');
    $stmt->execute([$accessToken, $refreshToken, $userId]);
}
```

---

## Need Help?

- **Documentation:** See [README.md](README.md) for full API documentation
- **Examples:** Check the `examples/` directory for more code samples
- **Issues:** Report bugs or ask questions on GitHub Issues
- **Support:** Contact BambooHR API Support at https://documentation.bamboohr.com/docs/api-support

---

## Quick Reference

| Task | Old (v1) | New (v2) |
|------|----------|----------|
| Initialize | `new BambooAPI($sub, $key)` | `(new ApiClient())->withApiKey($key)->forCompany($sub)->build()` |
| Get Employee | `$bamboo->getEmployee($id)` | `$client->employees()->getEmployee($id, $fields)` |
| Update Employee | `$bamboo->updateEmployee($id, $data)` | `$client->employees()->updateEmployee($id, $request)` |
| OAuth | Not supported | `->withOAuth($token)` or `->withOAuthRefresh(...)` |
| Error Handling | `BambooHTTPException` | `ApiException` |
| Namespace | `BambooHR\API` | `BhrSdk` |
