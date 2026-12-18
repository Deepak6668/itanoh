
<?php include 'include/header.php';?>

<style>
    .success-page {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0px 15px;
    }

    .success-wrapper {
        max-width: 650px;
        width: 100%;
        /*margin: 20px auto;*/
    }

    .success-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        text-align: center;
        padding: 40px 35px;
    }

    .success-icon {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        background: #eaf2ff;
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 22px;
        font-size: 36px;
    }

    .success-card h3 {
        font-size: 25px;
        font-weight: 600;
        color: #212529;
        margin-bottom: 12px;
    }

    .success-card p {
        font-size: 15px;
        line-height: 1.7;
        color: #6c757d;
        margin-bottom: 25px;
    }

    .success-info {
        background: #f8faff;
        border: 1px solid #e5edff;
        border-radius: 7px;
        padding: 13px 15px;
        margin-bottom: 25px;
        color: #495057;
        font-size: 13px;
    }

    .success-info i {
        color: #0d6efd;
        margin-right: 6px;
    }

    .success-actions {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .success-actions .btn {
        min-width: 145px;
        padding: 11px 20px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
    }

    .success-actions .btn-primary {
        background: #0d6efd;
        border-color: #0d6efd;
    }

    .success-actions .btn-primary:hover {
        background: #0b5ed7;
        border-color: #0b5ed7;
    }

    .success-actions .btn-outline-primary {
        color: #0d6efd;
        border-color: #0d6efd;
    }

    .success-actions .btn-outline-primary:hover {
        background: #0d6efd;
        color: #fff;
    }

    @media(max-width: 576px) {
        .success-card {
            padding: 30px 18px;
        }

        .success-card h3 {
            font-size: 21px;
        }

        .success-card p {
            font-size: 14px;
        }

        .success-actions {
            flex-direction: column;
        }

        .success-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="d-flex">

    <?php //include 'include/sidebar.php';?>

    <div class="content w-100 marketplace-section" style="width: 100% !important;">

        <div class="container-fluid p-0">

            <div class="success-page">

                <div class="success-wrapper">

                    <div class="success-card">

                        <div class="success-icon">
                            <i class="fa-solid fa-check"></i>
                        </div>

                        <h3>Payment Successful!</h3>

                        <p>
                            Thank you for your purchase. Your payment has been successfully processed.
                            Your order has been placed, and you can view your purchase details in the My Orders section.
                        </p>

                        <div class="success-info">
                            <i class="fa-solid fa-shield-halved"></i>
                            Your payment was completed successfully. Thank you for shopping with us!
                        </div>

                        <div class="success-actions">

                            <a class="btn btn-primary"
                               href="<?php echo base_url();?>/order">
                                <i class="fa-solid fa-box me-2"></i>
                                My Orders
                            </a>

                            <a class="btn btn-outline-primary"
                               href="<?php echo base_url();?>/marketplace">
                                <i class="fa-solid fa-store me-2"></i>
                                Back to Shop
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'include/footer.php';?>
