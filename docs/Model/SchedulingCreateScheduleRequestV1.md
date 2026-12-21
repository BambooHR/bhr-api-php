# # SchedulingCreateScheduleRequestV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | The name of the schedule |
**location_id** | **int** | The ID of the location the schedule belongs to |
**timezone** | **string** | The timezone of the schedule. Required for remote locations. For non-remote locations, the location timezone is used. | [optional]
**start_of_week** | **string** | The starting day of the week for the schedule |
**early_clock_in_threshold** | **int** | The threshold (in minutes) that an employee is allowed to clock in early to a shift on this schedule | [optional]
**late_clock_in_threshold** | **int** | The threshold (in minutes) after a shift starts before an employee is considered late clocking in | [optional]
**early_clock_out_threshold** | **int** | The threshold (in minutes) before a shift ends within which an employee is considered to have clocked out early | [optional]
**late_clock_out_threshold** | **int** | The threshold (in minutes) after a shift ends before an employee is considered to have clocked out late | [optional]
**manager_user_ids** | **int[]** | User IDs of managers for this schedule. At least one manager is required to create a schedule. |
**employee_ids** | **int[]** | Employee IDs assigned to this schedule | [optional]
**claims_require_approval_default** | **bool** | Whether a claim on a shift created under this schedule requires manager approval by default. Only applies at shift creation time. Defaults to true. | [optional]
**auto_publish_lead_time_unit** | **string** | Auto-publish lead time unit. Optional. If provided, autoPublishLeadTimeQuantity must also be provided as non-null in the same request — providing only one of the pair is invalid. Omit both to leave auto-publish disabled. | [optional]
**auto_publish_lead_time_quantity** | **int** | Auto-publish lead time quantity. Optional. If provided, autoPublishLeadTimeUnit must also be provided as non-null in the same request — providing only one of the pair is invalid. Omit both to leave auto-publish disabled. Must not exceed 8 when autoPublishLeadTimeUnit is &#39;weeks&#39;, or 56 when it is &#39;days&#39;. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
