# # SchedulingSchedulingEvaluationDecisionV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**action** | **string** | The action decided. An open-ended string. Known values: &#x60;CLAIM_SHIFT&#x60;, &#x60;APPROVE_SHIFT_CLAIM&#x60;. |
**outcome** | **string** | The outcome. Only &#x60;ALLOWED&#x60; permits the action; treat any other or unknown value as not permitting it. An open-ended string. Known values: &#x60;ALLOWED&#x60;, &#x60;BLOCKED&#x60;. |
**reasons** | [**\BhrSdk\Model\SchedulingSchedulingEvaluationDecisionReasonV1[]**](SchedulingSchedulingEvaluationDecisionReasonV1.md) | The reasons for the outcome, one per reason code. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
