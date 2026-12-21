# # SchedulingSchedulingShiftClaimEvaluationErrorV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**ref** | **string** | The &#x60;ref&#x60; of the request item that failed. |
**status** | **int** | The HTTP status the failure would have had as a request of its own. |
**code** | **string** | Machine-readable reason. Known values: &#x60;invalid_employee_id&#x60;, &#x60;invalid_shift_id&#x60;, &#x60;invalid_shift_claim_id&#x60;, &#x60;shift_claim_not_pending&#x60;, &#x60;employee_already_assigned&#x60;, &#x60;shift_full&#x60;, &#x60;employee_not_eligible_for_shift&#x60;. |
**title** | **string** | Short summary of the problem. |
**detail** | **string** | Explanation of the problem. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
