# # SchedulingUpdateSchedulingShiftRequestV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | The name of the shift | [optional]
**color** | **string** | 6 character color hex code. | [optional]
**capacity** | **int** | The expected headcount for the shift. If null, has no restrictions. | [optional]
**claimable** | **bool** | Whether employees can claim this shift. A claimable shift must have a capacity: a request that would leave the shift claimable with a null capacity is rejected with a 422. Not gated by any release toggle. | [optional]
**claims_require_approval** | **bool** | Whether a claim on this shift requires manager approval. | [optional]
**start** | **\DateTime** | UTC timestamp of the start of the shift. | [optional]
**end** | **\DateTime** | UTC timestamp of the end of the shift. | [optional]
**timezone** | **string** | The timezone for the shift. | [optional]
**recurrence_rule** | **string** | The recurrence rule. Follows the iCalendar RFC 5545 RRULE syntax. | [optional]
**recurrence_edit_option** | **string** | How should recurrence edits be effective? Edits will not affect any realized shifts regardless of option. | [optional]
**recurrence_dtstart** | **\DateTime** | The UTC start time for a recurring shift and the anchor point for the recurrence rule. | [optional]
**recurrence_dtend** | **\DateTime** | The UTC end time for a recurring shift. | [optional]
**recurrence_until** | **\DateTime** | The UTC datetime when the recurrence series stops generating new occurrences (UNTIL in RRULE). | [optional]
**employee_ids** | **int[]** | What employees are assigned to this shift? | [optional]
**unpublished_changes** | [**Null**](Null.md) | The pending changes that have not been published. Only accepts null to clear unpublished changes. | [optional]
**updated_at** | **\DateTime** | The &#x60;updatedAt&#x60; value last read for this shift. When provided, the update is rejected with a 409 if the shift has since changed. Omit to skip this check. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
