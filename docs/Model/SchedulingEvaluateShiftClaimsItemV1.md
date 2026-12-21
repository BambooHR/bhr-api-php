# # SchedulingEvaluateShiftClaimsItemV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**ref** | **string** | Your identifier for this item, unique within the request. The response echoes it on the item&#39;s result or error. |
**shift_claim_id** | **string** | Reference form: the existing claim to evaluate for approval, at its claimant and shift as they are now. Exclusive with &#x60;employeeId&#x60; and &#x60;shiftId&#x60;. A claim that does not exist and one the caller may not see both fail the item with &#x60;invalid_shift_claim_id&#x60;, a claim that is no longer pending fails it with &#x60;shift_claim_not_pending&#x60;, and a claim that approval would refuse fails it with that refusal code: &#x60;employee_already_assigned&#x60;, &#x60;shift_full&#x60; or &#x60;employee_not_eligible_for_shift&#x60;. | [optional]
**employee_id** | **int** | Proposal form: the employee who would claim the shift. Required with &#x60;shiftId&#x60;, and exclusive with &#x60;shiftClaimId&#x60;. | [optional]
**shift_id** | **string** | Proposal form: the shift they would claim. Required with &#x60;employeeId&#x60;, and exclusive with &#x60;shiftClaimId&#x60;. A recurring occurrence has a composite ID, &lt;definitionUuid&gt;_&lt;Ymd\\THis&gt;, which resolves to the occurrence once it has a row. A projected occurrence that has no row yet is never open, so it fails the item with &#x60;invalid_shift_id&#x60;. | [optional]
**actions** | **string[]** | The actions to decide. Each action gets its own evaluation in the result. A reference item takes exactly &#x60;APPROVE_SHIFT_CLAIM&#x60;, and a proposal item takes exactly &#x60;CLAIM_SHIFT&#x60;. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
