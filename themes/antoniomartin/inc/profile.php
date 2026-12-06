<?php
if (!defined('ABSPATH')) exit;
function am_profile() {
    return apply_filters('am_professional_profile', [
        'name'=>'Antonio Martín',
        'label'=>'AI Engineer | Software & Data Architect',
        'summary'=> 'Software and Data Architect with over two decades of career history, combining enterprise software engineering and distributed data platforms with hands-on projects in generative AI, LLMs and RAG. Currently pursuing a Master’s degree in Data Science and Engineering at UNED.',
        'about'=> 'My career spans international projects in banking, financial services, travel, gaming and enterprise technology. I focus on secure, scalable and resilient systems, combining Java, Python and cloud-native architecture with applied artificial intelligence.',
        'work'=>[
            ['Senior Software Engineer','Wata Factory (Client: Netfonds)','May 2026 – Present','Financial technology, backend microservices and AI-assisted engineering.'],
            ['Software Architect','PagoNxt','May 2021 – May 2026','Banking and payment systems, architectural modernisation and CI/CD optimisation.'],
            ['Senior Software Engineer','Wata Factory','September 2020 – April 2021','Java and Angular enterprise CRM solutions.'],
            ['Software Architect','Optima Gaming','May 2019 – September 2020','Microservices and distributed data processing.'],
            ['Data Engineer & Software Architect','Strategy Big Data','October 2017 – April 2019','Scala, Spark, ETL and BigQuery.'],
            ['Data Engineer & Software Architect','Datio Big Data','August 2016 – October 2017','Banking data lakes, Spark and Kafka.'],
            ['Senior Software Engineer','Thomas Cook Group, London','March 2014 – July 2016','REST APIs and travel platform integrations.'],
            ['Senior Developer','Opodo / eDreams ODIGEO','December 2011 – March 2014','Travel services and payment integrations.'],
            ['Developer & Analyst Programmer','Pap Tecnos / Tecnogram','May 2007 – November 2011','Enterprise Java applications for Airbus Military.'],
        ],
        'education'=>[
            ['Master’s Degree in Data Science and Engineering','UNED','September 2025 – Present · In progress'],
            ['Master’s in AI and Innovation','Founderz','2025 – 2026'],
            ['MBA with a Specialisation in Marketing','The Power School','2022 – 2024'],
            ['Computer Science Engineering Degree (EQF 7)','Comillas Pontifical University','2004 – 2007'],
            ['Technical Degree in Computer Science Engineering (EQF 6)','Comillas Pontifical University','2000 – 2004'],
        ],
        'internships'=>['Telefónica · London · 2005 – 2007','IFS Defence · London · 2004','Indra · Madrid · Summer 2003','Comillas Pontifical University · Madrid · 2001, 2002 and 2003'],
    ]);
}
add_filter('am_professional_profile',function($p){$r=json_decode(file_get_contents(__DIR__.'/resume.en.json'),true);if (!is_array($r)) return $p;$p['resume']=$r;return $p;},5);
