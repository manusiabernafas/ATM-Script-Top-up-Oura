<?php
session_start();
require '../config.php';
require '../layouts/header.php';
?>
<div class="row">
    <div class="col-lg-8 mx-auto mb-5">
        <div class="card bg-dark shadow">
            <div class="card-header">
                <h4><strong>Privacy Policy</strong></h4>
            </div>
            <div class="card-body">
                <h5>Privacy Policy for <?= config('web','title_web');?></h5>
                <p>At <?= config('web','title_web');?>, accessible from https://kspstore.my.id, one of our main priorities is the privacy of our visitors. This Privacy Policy document contains types of information that is collected and recorded by <?= config('web','title_web');?> and how we use it.</p>
                <p>If you have additional questions or require more information about our Privacy Policy, do not hesitate to contact us.</p>
                <h5>Log Files</h5>
                <p><?= config('web','title_web');?> follows a standard procedure of using log files. These files log visitors when they visit websites. All hosting companies do this and a part of hosting services' analytics. The information collected by log files include internet protocol (IP) addresses, browser type, Internet Service Provider (ISP), date and time stamp, referring/exit pages, and possibly the number of clicks. These are not linked to any information that is personally identifiable. The purpose of the information is for analyzing trends, administering the site, tracking users' movement on the website, and gathering demographic information. Our Privacy Policy was created with the help of the <a href="https://www.privacypolicyonline.com/privacy-policy-generator/">Privacy Policy Generator</a>.</p>
                <h5>Cookies and Web Beacons</h5>
                <p>Like any other website, <?= config('web','title_web');?> uses 'cookies'. These cookies are used to store information including visitors' preferences, and the pages on the website that the visitor accessed or visited. The information is used to optimize the users' experience by customizing our web page content based on visitors' browser type and/or other information.</p>
                <p>For more general information on cookies, please read <a href="https://www.privacypolicyonline.com/what-are-cookies/">the "Cookies" article from the Privacy Policy Generator</a>.</p>
                <h5>Privacy Policies</h5>
                <P>You may consult this list to find the Privacy Policy for each of the advertising partners of <?= config('web','title_web');?>.</p>
                <p>Third-party ad servers or ad networks uses technologies like cookies, JavaScript, or Web Beacons that are used in their respective advertisements and links that appear on <?= config('web','title_web');?>, which are sent directly to users' browser. They automatically receive your IP address when this occurs. These technologies are used to measure the effectiveness of their advertising campaigns and/or to personalize the advertising content that you see on websites that you visit.</p>
                <p>Note that <?= config('web','title_web');?> has no access to or control over these cookies that are used by third-party advertisers.</p>
                <h5>Third Party Privacy Policies</h5>
                <p><?= config('web','title_web');?> Privacy Policy does not apply to other advertisers or websites. Thus, we are advising you to consult the respective Privacy Policies of these third-party ad servers for more detailed information. It may include their practices and instructions about how to opt-out of certain options. </p>
                <p>You can choose to disable cookies through your individual browser options. To know more detailed information about cookie management with specific web browsers, it can be found at the browsers' respective websites. What Are Cookies?</p>
                <h5>Children's Information</h5>
                <p>Another part of our priority is adding protection for children while using the internet. We encourage parents and guardians to observe, participate in, and/or monitor and guide their online activity.</p>
                <p><?= config('web','title_web');?> does not knowingly collect any Personal Identifiable Information from children under the age of 13. If you think that your child provided this kind of information on our website, we strongly encourage you to contact us immediately and we will do our best efforts to promptly remove such information from our records.</p>
                <h5>Online Privacy Policy Only</h5>
                <p>This Privacy Policy applies only to our online activities and is valid for visitors to our website with regards to the information that they shared and/or collect in <?= config('web','title_web');?>. This policy is not applicable to any information collected offline or via channels other than this website.</p>
                <h5>Consent</h5>
                <p>By using our website, you hereby consent to our Privacy Policy and agree to its Terms and Conditions.</p>
            </div>
        </div>
    </div>
</div>

<?php require '../layouts/footer.php';?>