# # EmployeeTimeOffBulkUnassignPolicyAssignmentRecordV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**employee_id** | **int** | The internal employee ID from the record. |
**assignment_id** | **int** | The policy assignment ID from the record. |
**status** | **string** | Per-record outcome. Always &#x60;deleted&#x60;, including when there was nothing to unassign. |
**http_status** | **int** | The status the single unassign returns for the same record. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
