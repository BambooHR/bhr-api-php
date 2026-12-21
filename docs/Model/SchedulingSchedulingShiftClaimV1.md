# # SchedulingSchedulingShiftClaimV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The unique ID of this claim. | [readonly]
**shift_id** | **string** | The ID of the shift being claimed. | [readonly]
**employee_id** | **int** | The ID of the employee who claimed the shift. |
**status** | **string** | Where the claim stands. Only a pending claim can be withdrawn. A first-come-first-served claim is never pending because it is approved when it is created. |
**resolution_reason** | **string** | Why the claim was declined. Kept separate from status so that being denied and the shift filling are distinguishable. | [readonly]
**created_at** | **\DateTime** | UTC timestamp when the claim was received. This is the single source of truth for queue order. | [readonly]
**updated_at** | **\DateTime** | UTC timestamp when the claim was last updated. | [readonly]
**shift** | [**\BhrSdk\Model\SchedulingSchedulingShiftClaimShiftV1**](SchedulingSchedulingShiftClaimShiftV1.md) | A read-only summary of the claimed shift, present on every claim including one whose shift has filled or been deleted. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
