# # TimeOffPolicyV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | The unique identifier for the time off policy. | [optional] [readonly]
**name** | **string** | The name of the time off policy. | [optional]
**category_id** | **int** | The id of the time off category this policy belongs to. | [optional]
**type** | **string** | The type of the time off policy. | [optional]
**current_version** | [**\BhrSdk\Model\TimeOffPolicyVersionV1**](TimeOffPolicyVersionV1.md) | The currently effective version of the policy, with its milestones inlined. Null for UNLIMITED and MANUAL policies, and for accruing policies that have no active version currently in effect. | [optional]
**assigned_employee_count** | **int** | The number of active employees currently assigned to this policy. | [optional] [readonly]
**created_at** | **\DateTime** | UTC timestamp when the policy was created. | [optional] [readonly]
**updated_at** | **\DateTime** | UTC timestamp when the policy was last updated. Null when the policy has never been updated. | [optional] [readonly]
**deleted_at** | **\DateTime** | UTC timestamp when the policy was deleted. Always null because deleted policies are excluded from the API. | [optional] [readonly]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
