/* Only the original logos have large padded square canvases. Keep uploads uncropped. */
:is(#software-card .sc-preview strong, .wn-home .wn-product h3) img:is(
    [src$="/18581Steps_erp_logo.png"],
    [src$="/11784Human_Resources_Management_System_Steps_HRMS_logo.png"],
    [src$="/14923Accounting_and_Financial_System_Steps_AFS_logo.png"],
    [src$="/19105Supply_Chain_and_Material_Management_System_Steps_SCM_logo.png"],
    [src$="/17048Inventory_Management_System_Steps_IMS_logo.png"],
    [src$="/10693Production_Process_Management_System_Steps_PPMS_logo.png"],
    [src$="/10074Sales_and_Distribution_Management_System_Steps_SDM_logo.png"],
    [src$="/19614Depot_Integration_System_Steps_DIS_logo.png"],
    [src$="/13328Customer_Relationship_Management_System_STEPS_CRM_logo.png"],
    [src$="/17732Fixed_Asset_Management_System_STEPS_FAMS_logo.png"],
    [src$="/10438Fund_Management_System_Steps_FMS_logo.png"],
    [src$="/18481Vehicle_Management_System_Steps_VMS_logo.png"],
    [src$="/11300Steps_Point_Of_Sale_STEPS_POS_logo.png"],
    [src$="/17319vat_bangla_vat_management_system_logo.png"]
) {
    object-fit: cover;
    object-position: center;
    width: var(--logo-width, 86px);
    height: 32px;
}
img[src$="/18581Steps_erp_logo.png"] { --logo-width: 144px; }
img[src$="/17319vat_bangla_vat_management_system_logo.png"] { --logo-width: 116px; }
