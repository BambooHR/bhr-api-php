# # TimeOffCreatePolicyV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | The name of the time off policy. Must be unique among the category&#39;s active policies. |
**category_id** | **int** | The id of the time off category this policy belongs to. |
**type** | **string** | The type of the time off policy. |
**version** | [**\BhrSdk\Model\TimeOffCreatePolicyVersionV1**](TimeOffCreatePolicyVersionV1.md) | The initial version of the policy, with its milestones inlined. Required for ACCRUING policies; must be omitted for UNLIMITED and MANUAL. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
